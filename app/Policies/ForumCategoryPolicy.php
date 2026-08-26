<?php

namespace App\Policies;

use App\Models\User;

// Estrutura do fórum (categorias) é gerida só por admins, via Gate::before.
class ForumCategoryPolicy
{
    public function create(User $user): bool
    {
        return false;
    }

    public function delete(User $user): bool
    {
        return false;
    }
}
