<?php

/**
 * Autor: Johan Abisaid Buenaventura Avila (Desarrollador Backend)
 * Módulo: Acceso (CU-01 y CU-02) · Tareas 4.8, Plan 02, y 5.1, Plan 03
 * Proyecto: Sistema Web para Farmacia y Consultorio "Vida"
 */

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!in_array(auth()->user()->rol, $roles)) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }

        return $next($request);
    }
}
