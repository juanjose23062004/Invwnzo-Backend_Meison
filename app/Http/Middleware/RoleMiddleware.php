<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'No autenticado'], 401);
        }

        if (!in_array($user->rol, $roles)) {
            return response()->json([
                'message' => 'No autorizado',
                'rol_actual' => $user->rol,
                'roles_permitidos' => $roles
            ], 403);
        }

        return $next($request);
    }
}
