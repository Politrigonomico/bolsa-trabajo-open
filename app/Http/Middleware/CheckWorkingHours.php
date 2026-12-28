<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class CheckWorkingHours
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Permitir bypass para mantenimiento desde el archivo .env
        if (config('security.bypass_working_hours', false)) {
            return $next($request);
        }

        // 2. Permitir la ruta de fuera de servicio para evitar bucles de redirección
        if ($request->routeIs('offline','portal.*')) {
            return $next($request);
        }

        // 3. Obtener la hora actual en la zona de Argentina
        $now = Carbon::now('America/Argentina/Buenos_Aires');

        // Sábado y Domingo son no laborables
        $esFinDeSemana = $now->isWeekend();

        // Rango permitido de 06:00 am a 14:00 pm
        $horaInicio = Carbon::createFromTime(6, 0, 0, 'America/Argentina/Buenos_Aires');
        $horaFin = Carbon::createFromTime(14, 0, 0, 'America/Argentina/Buenos_Aires');
        
        $fueraDeHorario = !$now->between($horaInicio, $horaFin);

        if ($esFinDeSemana || $fueraDeHorario) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Sistema fuera de servicio. Horario laboral: Lunes a Viernes de 06:00 a 14:00.',
                ], 503);
            }

            return redirect()->route('offline');
        }

        return $next($request);
    }
}
