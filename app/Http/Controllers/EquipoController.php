<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EquipoController extends Controller
{
    public function index(){
        return view('equipo',['users'=>User::orderBy('name')->get()]);
    }

    public function save(Request $request,?User $usuario=null){
        $data=$request->validate([
            'name'=>['required','string','max:60',Rule::unique('users')->ignore($usuario)],
            'email'=>['required','email','max:200',Rule::unique('users')->ignore($usuario)],
            'rol'=>'required|in:admin,operador,consulta',
            'password'=>[$usuario?'nullable':'required','string','min:12','max:72','confirmed'],
        ]);
        $u=$usuario ?? new User;
        $u->name=$data['name'];
        $u->email=$data['email'];
        $self=$u->id===auth()->id();
        $u->rol=$self?'admin':$data['rol'];
        $u->activo=$self || $request->boolean('activo');
        if (!empty($data['password'])) $u->password=$data['password'];
        $u->save();
        if (!$self && config('session.driver')==='database') DB::table('sessions')->where('user_id',$u->id)->delete();
        $request->attributes->set('audit_id',$u->id.' · '.$u->rol.($u->activo?'':' · baja'));
        return back()->with('success','Cuenta guardada.');
    }

    public function audit(){
        return view('auditoria',['events'=>DB::table('auditoria')->join('users','users.id','=','auditoria.user_id')
            ->select('auditoria.*','users.name')->orderByDesc('auditoria.id')->paginate(30)]);
    }
}
