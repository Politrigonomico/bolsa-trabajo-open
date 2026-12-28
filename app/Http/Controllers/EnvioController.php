<?php
namespace App\Http\Controllers;

use App\Models\{Empresa,Postulante};
use App\Jobs\GenerarCvPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Mail,Storage};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mime\Email;

class EnvioController extends Controller
{
    public function index(Request $request)
    {
        $q=trim($request->validate(['q'=>'nullable|string|max:100'])['q'] ?? '');
        $empresas=Empresa::with('rrhh')->orderByDesc('portal')->latest()->get();
        $profiles=Postulante::with('rubro')->whereNotNull('autoriza_cv')->when($q!=='',fn($b)=>$b->where(fn($b)=>$b
            ->where('nombre','like',"%$q%")->orWhere('apellido','like',"%$q%")
            ->orWhere('localidad','like',"%$q%")->orWhereHas('rubro',fn($r)=>$r->where('rubro','like',"%$q%"))))
            ->orderByDesc('id')->paginate(25)->withQueryString();
        $history=DB::table('envios_cv')->orderByDesc('id')->limit(15)->get();
        return view('envios',compact('empresas','profiles','history','q'));
    }

    public function verify(Request $request,Empresa $empresa)
    {
        $request->validate(['email'=>'required|email','confirmado'=>'accepted']);
        abort_unless($empresa->rrhh?->email===$request->email,409);
        $empresa->correo_verificado=$request->email;
        $empresa->save();
        return back()->with('success','Contacto verificado por la oficina.');
    }

    public function consent(Request $request, Postulante $postulante)
    {
        $request->validate(['confirmado'=>'accepted','autorizar'=>'required|boolean']);
        $postulante->autoriza_cv=$request->boolean('autorizar')?now():null;
        $postulante->save();
        $request->attributes->set('audit_id',$postulante->id.($postulante->autoriza_cv?' · autorizado':' · revocado'));
        return back()->with('success','Permiso actualizado.');
    }

    private function selection(array $data):array
    {
        $e=Empresa::with('rrhh')->findOrFail($data['empresa']);
        $profiles=Postulante::whereIn('id',$data['ids'])->whereNotNull('autoriza_cv')->orderBy('id')->get();
        if (!$e->correo_verificado || $e->correo_verificado!==$e->rrhh?->email || count($data['ids'])!==$profiles->count()){
            throw ValidationException::withMessages(['ids'=>'Revisá el destinatario y la autorización de cada perfil.']);
        }
        return [$e,$profiles];
    }

    private function smtp():bool
    {
        return config('mail.default')==='smtp' && !str_ends_with(DB::connection()->getDatabaseName(),'_demo')
            && filter_var(config('mail.from.address'),FILTER_VALIDATE_EMAIL)
            && config('mail.from.address')!=='hello@example.com';
    }

    public function preview(Request $request)
    {
        $data=$request->validate(['empresa'=>'required|integer','ids'=>'required|array|min:1|max:8','ids.*'=>'integer|distinct',
            'mensaje'=>'required|string|max:1800','asunto'=>'required|string|max:150|not_regex:/[\r\n]/']);
        [$e,$profiles]=$this->selection($data);
        foreach ($profiles as $profile) {
            GenerarCvPdf::ensureCurrent($profile);
        }
        $token=(string) Str::uuid();
        $request->session()->put('envio', $data+['token'=>$token,'destino'=>$e->correo_verificado,
            'version'=>$profiles->map(fn($p)=>[$p->updated_at,$p->cv_pdf])->toJson(),'hasta'=>time()+900,'usuario'=>auth()->id()]);
        return view('confirmar-envio',compact('e','profiles','token','data')+['smtp'=>$this->smtp()]);
    }

    public function send(Request $request)
    {
        $request->validate(['token'=>'required|uuid','modo'=>'required|in:correo,borrador','confirmado'=>'accepted']);
        $d=session('envio');
        if (!$d || $d['token']!==$request->token || $d['usuario']!==auth()->id() || $d['hasta']<time())
            return redirect()->route('envios')->with('error','La revisión venció. Volvé a seleccionar los perfiles.');
        [$e,$profiles]=$this->selection($d);
        if ($e->correo_verificado!==$d['destino'] || $d['version']!==$profiles->map(fn($p)=>[$p->updated_at,$p->cv_pdf])->toJson())
            return redirect()->route('envios')->with('error','Los datos cambiaron. Revisá el envío nuevamente.');
        $direct=$request->modo==='correo';
        abort_if($direct && !$this->smtp(),403);
        $email=(new Email)->to($d['destino'])->subject($d['asunto'])->text($d['mensaje']);
        if ($direct) $email->from(config('mail.from.address'));
        else { $email->from($this->smtp()?config('mail.from.address'):'oficina@example.invalid'); $email->getHeaders()->addTextHeader('X-Unsent','1'); }
        $disk=Storage::disk('private');
        $bytes=0;
        foreach ($profiles as $p){
            GenerarCvPdf::ensureCurrent($p);
            $path='cvs/'.$p->cv_pdf;
            $bytes+=$disk->size($path);
            if ($bytes>12000000) return redirect()->route('envios')->with('error','Los adjuntos superan 12 MB. Elegí menos perfiles.');
            $email->attach($disk->get($path),'CV-'.Str::slug($p->nombre.' '.$p->apellido).'-'.$p->id.'.pdf','application/pdf');
        }
        $inserted=DB::table('envios_cv')->insertOrIgnore(['user_id'=>auth()->id(),'empresa_id'=>$e->id,
            'destino'=>$d['destino'],'perfiles'=>json_encode($d['ids']),'estado'=>$direct?'procesando':'borrador',
            'token'=>$d['token'],'created_at'=>now(),'updated_at'=>now()]);
        abort_unless($inserted,409);
        session()->forget('envio');
        if (!$direct) return response($email->toString(),200,['Content-Type'=>'message/rfc822','Content-Disposition'=>'attachment; filename="Recomendaciones.eml"']);
        $record=DB::table('envios_cv')->where('token',$d['token']);
        try {
            $sent=Mail::mailer('smtp')->getSymfonyTransport()->send($email);
            if (!$sent) throw new \RuntimeException();
        } catch (\Throwable $error) {
            $record->update(['estado'=>'sin confirmar','updated_at'=>now()]);
            return redirect()->route('envios')->with('error','No se confirmó el envío. Revisá el servidor antes de reintentar.');
        }
        $record->update(['estado'=>'aceptado por SMTP','updated_at'=>now()]);
        return redirect()->route('envios')->with('success','El servidor de correo aceptó el mensaje.');
    }
}

