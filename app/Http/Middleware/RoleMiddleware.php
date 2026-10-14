<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Vérifier le rôle de l'utilisateur connecté.
     */
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {
        if (!$request->user()) {
            return response()->json([
                'message' => 'Authentification obligatoire',
            ], 401);
        }

        if ($request->user()->role !== $role) {
            return response()->json([
                'message' => 'Accès refusé. Autorisation insuffisante.',
            ], 403);
        }

        return $next($request);
    }
}
