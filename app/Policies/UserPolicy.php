<?php

namespace App\Policies;

use App\Models\User;

// A gestão de utilizadores (listar todos, mudar role, apagar conta de
// outra pessoa) é 100% reservada a admins — chega cá só via Gate::before,
// por isso todos os métodos abaixo devolvem "false" para um utilizador
// normal: é a documentação explícita da regra, mesmo nunca sendo avaliada
// na prática para um pedido de admin.
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return false;
    }

    public function update(User $user, User $target): bool
    {
        return false;
    }

    public function delete(User $user, User $target): bool
    {
        return false;
    }
}
