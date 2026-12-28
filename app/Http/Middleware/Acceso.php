<?php
namespace App\Http\Middleware;

use Illuminate\Support\Facades\{Auth,DB};
use Illuminate\Database\Eloquent\Model;

class Acceso
{
    public function handle($request, $next)
    {
        $user = $request->user();
        if (!$user->activo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login');
        }
        $name = $request->route()->getName();
        $admin = $user->rol === 'admin';
        $restricted = $request->routeIs('configuracion.*','marca','marca.*','equipo*','auditoria');
        abort_if(!$admin && ($restricted || $request->isMethod('delete')),403);
        if (!$admin && $user->rol !== 'operador') {
            abort_unless($request->isMethodSafe() && $request->routeIs('index','vacantes.index'),403);
        }
        $response = $next($request);
        $response->headers->set('Cache-Control','private, no-store');
        if ((!$request->isMethodSafe() || $request->routeIs('*.cv.*','*.pdf','configuracion.exportar.*'))
            && $response->getStatusCode()<400 && !in_array('error',session()->get('_flash.new',[]),true)) {
            $ids = collect($request->route()->parameters())->map(fn($v)=>$v instanceof Model ? $v->getKey() : (int)$v);
            DB::table('auditoria')->insert(['user_id'=>$user->id,'accion'=>$name,
                'referencia'=>$request->attributes->get('audit_id') ?: $ids->implode(' / '),'fecha'=>now()]);
        }
        return $response;
    }
}
