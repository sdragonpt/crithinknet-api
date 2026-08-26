<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Gate::before corre ANTES de qualquer Policy. Se o utilizador é
        // admin, devolvemos "true" logo aqui e a Policy correspondente nem
        // chega a ser chamada — é assim que o backoffice tem acesso total
        // sem termos de repetir "if ($user->isAdmin()) return true;" em
        // cada um dos métodos de cada Policy.
        Gate::before(function ($user, string $ability) {
            return $user->isAdmin() ? true : null; // null = "continua a decidir normalmente"
        });
    }
}
