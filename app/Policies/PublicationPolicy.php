<?php

namespace App\Policies;

use App\Models\Publication;
use App\Models\User;

// Nota geral sobre as policies deste projeto: o Gate::before no
// AppServiceProvider já dá "sim" automático a qualquer pedido feito por um
// admin, ANTES de qualquer método aqui ser chamado. Por isso estas policies
// só precisam de descrever as regras para utilizadores normais.
class PublicationPolicy
{
    // Publicações são o "backoffice" pedido: só admins criam/editam/apagam
    // (isso é tratado pelo Gate::before — aqui, para um utilizador normal,
    // a resposta é sempre "não").
    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Publication $publication): bool
    {
        return false;
    }

    public function delete(User $user, Publication $publication): bool
    {
        return false;
    }
}
