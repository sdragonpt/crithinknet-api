<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    // Qualquer utilizador autenticado pode comentar — isto é decidido no
    // controller (auth:sanctum) e não precisa de policy própria para "create".

    // Só o autor do comentário o pode editar (admins já passam pelo Gate::before).
    public function update(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id;
    }
}
