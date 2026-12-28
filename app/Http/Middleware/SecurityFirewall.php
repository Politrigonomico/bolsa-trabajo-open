<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class SecurityFirewall
{
    /**
     * Patrones de detección de SQL Injection y XSS
     */
    protected array $patterns = [
        // SQL Injection (bloquea palabras clave específicas en contextos de consulta)
        '/\b(union\s+select|select\s+.*\s+from|insert\s+into|delete\s+from|drop\s+table|alter\s+table|truncate\s+table)\b/i',
        '/(\/\*.*?\*\/|;\s*--|;\s*#)/i', // Comentarios SQL específicos
        '/[\'\"]\s*(or|and)\s*[\'\"]?\d+[\'\"]?\s*=\s*[\'\"]?\d+/i', // Inyecciones lógicas clásicas (ej: ' OR 1=1)
        '/\b(exec|execute|xp_cmdshell)\b/i',
        
        // Cross-Site Scripting (XSS) / Inyección HTML
        '/<script\b[^>]*>(.*?)<\/script>/is',
        '/src\s*=\s*[\'"]?javascript:/i',
        '/\bon(load|error|click|mouseover|focus)\s*=/i',
        '/javascript\s*:/i',
        '/<iframe\b[^>]*>/i',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // Omitir ciertos campos que legítimamente podrían contener símbolos, por ejemplo contraseñas
        $inputsToScan = $request->except(['password', 'password_confirmation', '_token']);

        if ($this->hasMaliciousData($inputsToScan)) {
            Log::warning('Intento de ataque detectado por Firewall de Seguridad:', [
                'ip' => $request->ip(),
                'route' => $request->route()?->getName(),
                'metodo' => $request->method(),
            ]);

            abort(403, 'Acción bloqueada por razones de seguridad (detección de firmas sospechosas).');
        }

        return $next($request);
    }

    protected function hasMaliciousData($data): bool
    {
        if (is_array($data)) {
            foreach ($data as $value) {
                if ($this->hasMaliciousData($value)) {
                    return true;
                }
            }
        } elseif (is_string($data)) {
            foreach ($this->patterns as $pattern) {
                if (preg_match($pattern, $data)) {
                    return true;
                }
            }
        }

        return false;
    }
}
