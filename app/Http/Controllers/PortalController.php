<?php
namespace App\Http\Controllers;

use App\Models\{Postulante,Empresa,Rubro,Carnet,Localidad};
use App\Jobs\GenerarCvPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Storage};

class PortalController extends Controller
{
    public function form(){
        return view('portal.cv',[
            'rubros'=>Rubro::orderBy('rubro')->get(),
            'localidades'=>Localidad::orderBy('nombre')->get(),
            'carnets'=>Carnet::orderBy('carnetTipo')->get(),
        ]);
    }

    public function empresa(Request $request){
        $request->validate(['cuit'=>'required|string|regex:/^\d{2}-?\d{8}-?\d$/']);
        $request->merge(['cuit'=>str_replace('-','',$request->cuit)]);
        $data=$request->validate([
            'razon_social'=>'required|string|max:150','cuit'=>'required|unique:empresas,cuit',
            'rubro_empresa'=>'required|string|max:100','observacion'=>'nullable|string|max:500',
            'contacto'=>'required|string|max:100','telefono'=>'required|string|max:50',
            'email'=>'required|email|max:200','acepto'=>'accepted'
        ],['cuit.unique'=>'No pudimos completar el alta. Contactá a la oficina para revisar tus datos.']);
        DB::transaction(function() use($data){
            $e=new Empresa(collect($data)->only('razon_social','cuit','rubro_empresa','observacion')->all());
            $e->portal=true;
            $e->save();
            $e->rrhh()->create(collect($data)->only('contacto','telefono','email')->all());
        });
        return redirect()->route('portal.home')->with('success','Recibimos tu solicitud. La oficina verificará los datos de la empresa antes de compartir perfiles.');
    }

    public function store(Request $request){
        $data=$request->validate([
            'nombre'=>'required|string|max:65','apellido'=>'required|string|max:65',
            'email'=>'required|email|max:160|unique:postulantes,email','telefono'=>'required|string|max:20',
            'localidad'=>'required|string|max:100|not_regex:/^\d+$/','rubro_id'=>'required|integer|exists:rubros,id',
            'foto'=>'nullable|image|mimes:jpeg,png|max:2048|dimensions:max_width=3000,max_height=3000',
            'estudios_cursados'=>'nullable|string|max:600','experiencia_laboral'=>'nullable|string|max:700',
            'movilidad_propia'=>'nullable|boolean','nivel'=>'nullable|in:primaria,secundaria,terciario,universidad',
            'carnets'=>'nullable|array|max:12','carnets.*'=>'integer|distinct|exists:carnets,id',
            'acepto'=>'accepted','compartir'=>'accepted'
        ],['compartir.accepted'=>'Para participar, autorizá el envío del CV a empresas verificadas.', 'acepto.accepted'=>'Aceptá el registro de tu perfil en la oficina.', 'email.unique'=>'No pudimos completar el alta. Contactá a la oficina para revisar tu inscripción.']);
        $p=new Postulante(collect($data)->only('nombre','apellido','email','telefono','localidad','rubro_id',
            'estudios_cursados','experiencia_laboral','movilidad_propia')->all());
        $p->portal=true;
        $p->autoriza_cv=now();
        if (!empty($data['nivel'])) $p->{'estudios_'.$data['nivel']}=true;
        $p->carnet_check=!empty($data['carnets']);
        try {
            DB::transaction(function() use($p,$data,$request){
                if ($file=$request->file('foto')) $p->foto=basename($file->store('fotos','private'));
                $p->save();
                $p->rubros()->sync([$p->rubro_id]);
                $p->carnets()->sync($data['carnets'] ?? []);
                GenerarCvPdf::dispatchSync($p);
                $p->refresh();
            });
        } catch (\Throwable $error) {
            if ($p->foto) Storage::disk('private')->delete('fotos/'.$p->foto);
            if ($p->cv_pdf) Storage::disk('private')->delete('cvs/'.$p->cv_pdf);
            throw $error;
        }
        $request->session()->put('cv_reciente',[$p->id,now()->addMinutes(20)->timestamp]);
        return redirect()->route('portal.listo');
    }

    public function listo(Request $request){
        [$id,$until]=$request->session()->get('cv_reciente',[null,0]);
        abort_unless($id && $until>now()->timestamp,404);
        if (!$request->routeIs('portal.pdf')) return response()->view('portal.listo')->header('Cache-Control','private, no-store');
        $p=Postulante::where('portal',true)->findOrFail($id);
        GenerarCvPdf::ensureCurrent($p);
        return Storage::disk('private')->download('cvs/'.$p->cv_pdf,'Curriculum.pdf',['Cache-Control'=>'private, no-store']);
    }
}

