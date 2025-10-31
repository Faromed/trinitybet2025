<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Vérifie si l'utilisateur est authentifié
        if (!auth()->check()) {
            return response()->json(['error' => 'Non authentifié.'], 401);
        }
        
        // 2. Vérifie le champ 'role'
        if (auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Si le rôle n'est pas 'admin'
        return response()->json(['error' => 'Accès refusé. Droits d\'administrateur requis.'], 403);
    }
}