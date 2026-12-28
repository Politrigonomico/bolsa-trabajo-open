<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Sitio
{
    public function handle(Request $request, Closure $next)
    {
        $portal=config('municipio.portal');
        $gestion=config('municipio.gestion');
        abort_if($portal===$gestion || !in_array($request->getHost(),[$portal,$gestion],true),404);
        $publico=$request->getHost()===$portal;
        config([
            'session.cookie'=>($publico?'portal_':'gestion_').config('municipio.cookie'),
            'session.domain'=>null,
            'session.path'=>$publico?'/empleo':'/',
        ]);
        $response=$next($request);
        $response->headers->set('Referrer-Policy','same-origin');
        $response->headers->set('X-Content-Type-Options','nosniff');
        if ($publico) $response->headers->set('Cache-Control','private, no-store');
        return $response;
    }
}

