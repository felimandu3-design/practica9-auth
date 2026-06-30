<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloCelular
{
    public function handle(Request $request, Closure $next): Response
    {
        $userAgent = $request->header('User-Agent');

        // Detectamos palabras clave de dispositivos móviles en el User-Agent
        if (preg_match('/(android|iphone|ipad|mobile)/i', $userAgent)) {
            // Evitamos bucle infinito si ya se encuentra en la ruta /movil
            if (!$request->is('movil')) {
                return redirect('/movil');
            }
        }

        return $next($request);
    }
}