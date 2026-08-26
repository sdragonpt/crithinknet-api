<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Usado nas rotas de gestão de utilizadores (/api/admin/users) — mais direto
// que uma Policy para "esta secção inteira de rotas é só para admins",
// enquanto as Policies tratam de regras por-recurso (ex: "és o dono deste
// comentário?").
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            return response()->json([
                'error' => ['message' => 'Apenas administradores podem aceder a este recurso.'],
            ], 403);
        }

        return $next($request);
    }
}
