<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    // Mesma lógica da PublicationPolicy: só admins gerem eventos
    // (via Gate::before); utilizadores normais nunca passam daqui.
    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Event $event): bool
    {
        return false;
    }

    public function delete(User $user, Event $event): bool
    {
        return false;
    }
}
