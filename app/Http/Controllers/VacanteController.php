<?php
namespace App\Http\Controllers;

use App\Models\{Empresa,Rubro,Postulante,Vacante,Candidatura};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VacanteController extends Controller
{
    public function index()
    {
        $vacantes=Vacante::with('empresa','rubro')->withCount(['candidaturas',
            'candidaturas as cubiertos'=>fn($q)=>$q->where('estado','contratado')])
            ->orderBy('cerrada')->latest()->paginate(16);
        return view('vacantes',compact('vacantes'));
    }

    public function form(?Vacante $vacante=null)
    {
        return view('vacante-form',['v'=>$vacante ?? new Vacante,
            'empresas'=>Empresa::orderBy('razon_social')->get(),'rubros'=>Rubro::orderBy('rubro')->get()]);
    }

    public function save(Request $request, ?Vacante $vacante=null)
    {
        $data=$request->validate(['titulo'=>'required|string|max:120','empresa_id'=>'required|integer|exists:empresas,id',
            'rubro_id'=>'required|integer|exists:rubros,id','cupos'=>'required|integer|min:1|max:1000',
            'localidad'=>'required|string|max:100','requisitos'=>'nullable|string|max:2000']);
        $v=DB::transaction(function() use ($vacante,$data){
            $v=$vacante ? Vacante::lockForUpdate()->findOrFail($vacante->id) : new Vacante;
            if ($v->exists) {
                $this->check(!$v->cerrada,'Reabrí la búsqueda para modificarla.');
                $this->check($v->empresa_id==$data['empresa_id'] || !$v->candidaturas()->exists(),'No se puede cambiar la empresa con perfiles vinculados.');
                $this->check($v->candidaturas()->where('estado','contratado')->count()<=$data['cupos'],'Ya hay más contratos que cupos.');
            }
            $v->fill($data)->save();
            return $v;
        });
        $request->attributes->set('audit_id',$v->id);
        return redirect()->route('vacantes.show',$v);
    }

    public function status(Request $request,Vacante $vacante)
    {
        $vacante->cerrada=$request->validate(['cerrada'=>'required|boolean'])['cerrada'];
        $vacante->save();
        $request->attributes->set('audit_id',$vacante->id.($vacante->cerrada?' · cierre':' · reapertura'));
        return back();
    }

    public function show(Request $request, Vacante $vacante)
    {
        $vacante->load('empresa','rubro','candidaturas.postulante');
        $q=trim($request->validate(['q'=>'nullable|string|max:80'])['q'] ?? '');
        $matches=Postulante::whereNotIn('id',$vacante->candidaturas->pluck('postulante_id'))
            ->with('rubro','rubros')
            ->when($q!=='',fn($query)=>$query->whereRaw("CONCAT(nombre,' ',apellido) LIKE ?",["%$q%"]),
                fn($query)=>$query->where(fn($b)=>$b->where('rubro_id',$vacante->rubro_id)
                    ->orWhereHas('rubros',fn($r)=>$r->where('rubros.id',$vacante->rubro_id))))
            ->orderBy('apellido')->paginate(8)->withQueryString();
        $history=DB::table('movimientos as m')->join('candidaturas as c','c.id','=','m.candidatura_id')
            ->join('users as u','u.id','=','m.user_id')->join('postulantes as p','p.id','=','c.postulante_id')
            ->where('c.vacante_id',$vacante->id)->select('m.*','u.name','p.nombre','p.apellido')
            ->orderByDesc('m.id')->paginate(12,['*'],'historial')->withQueryString();
        return view('tablero',['v'=>$vacante,'etapas'=>Candidatura::ETAPAS]+compact('matches','history','q'));
    }

    public function move(Request $request,Vacante $vacante)
    {
        $data=$request->validate(['postulante_id'=>'required|integer|exists:postulantes,id',
            'estado'=>'required|in:'.implode(',',array_keys(Candidatura::ETAPAS)),
            'anterior'=>'required|string','nota'=>'nullable|string|max:500']);
        DB::transaction(function() use ($vacante,$data,$request){
            $v=Vacante::lockForUpdate()->findOrFail($vacante->id);
            $this->check(!$v->cerrada,'La búsqueda está cerrada.');
            $c=$v->candidaturas()->firstOrNew(['postulante_id'=>$data['postulante_id']]);
            $this->check(($c->estado ?? 'nuevo')===$data['anterior'],'El tablero cambió. Actualizá la página.');
            $this->check($c->exists || $data['estado']==='seleccion','Primero agregá el perfil.');
            $this->check($c->estado!==$data['estado'],'Elegí otra etapa.');
            if ($data['estado']==='contratado') {
                $this->check($v->candidaturas()->where('estado','contratado')->count()<$v->cupos,'No quedan cupos libres.');
            }
            $c->estado=$data['estado'];
            $v->candidaturas()->save($c);
            DB::table('movimientos')->insert(['candidatura_id'=>$c->id,'user_id'=>auth()->id(),
                'estado'=>$c->estado,'nota'=>$data['nota'] ?? null,'created_at'=>now(),'updated_at'=>now()]);
            $request->attributes->set('audit_id',$v->id.' / '.$c->id.' · '.$c->estado);
        });
        return redirect()->route('vacantes.show',$vacante);
    }

    private function check($ok,$message)
    {
        if (!$ok) throw ValidationException::withMessages(['vacante'=>$message]);
    }
}
