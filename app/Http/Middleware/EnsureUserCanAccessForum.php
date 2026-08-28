<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Aplicado às rotas de LEITURA do fórum (categorias/tópicos/respostas).
// O fórum deixou de ser público: só quem tem sessão iniciada E já foi
// verificado por um admin (ou é o próprio admin) pode ver o conteúdo —
// ver User::canParticipateInForum(). As rotas de escrita já tinham esta
// verificação feita "à mão" nos controllers; aqui cobrimos a leitura.
class EnsureUserCanAccessForum
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->canParticipateInForum()) {
            return response()->json([
                'error' => ['message' => 'Precisas de ter sessão iniciada e a conta verificada para acederes ao fórum.'],
            ], 403);
        }

        return $next($request);
    }
}
