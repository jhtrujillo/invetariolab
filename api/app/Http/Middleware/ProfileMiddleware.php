<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProfileMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $module_ur, string $action = null): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(401, 'No autenticado');
        }

        // If user is admin_maestro, allow everything
        if ($user->hasProfile('admin_maestro')) {
            return $next($request);
        }

        // Check if user has a profile with the requested module and action
        $hasAccess = false;
        foreach ($user->profiles as $profile) {
            $module = $profile->modules()->where('relative_ur', $module_ur)->first();
            if ($module) {
                if (!$action) {
                    $hasAccess = true;
                    break;
                }
                
                $pivotColumn = 'can_' . $action;
                if ($module->pivot->$pivotColumn) {
                    $hasAccess = true;
                    break;
                }
            }
        }

        if (!$hasAccess) {
            abort(403, 'Acceso denegado. No tienes permisos para realizar esta acción en este módulo.');
        }

        return $next($request);
    }
}
