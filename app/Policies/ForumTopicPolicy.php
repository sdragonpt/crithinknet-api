<?php

namespace App\Policies;

use App\Models\ForumTopic;
use App\Models\User;

class ForumTopicPolicy
{
    // Criar um tópico é permitido a qualquer utilizador autenticado, desde
    // que a categoria não esteja bloqueada — validamos isso no controller.

    public function update(User $user, ForumTopic $topic): bool
    {
        return $user->id === $topic->user_id && ! $topic->is_locked;
    }

    public function delete(User $user, ForumTopic $topic): bool
    {
        return $user->id === $topic->user_id;
    }
}
