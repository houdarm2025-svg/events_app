<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EventPolicy
{
    use HandlesAuthorization;


    public function before(User $user, $ability)
    {
        if ($user->role === 'admin') {
            return true;
        }
    }

    public function create(User $user)
    {
        return true; 
    }

    public function update(User $user, Event $event)
    {
        return $user->id === $event->user_id; 
    }

    public function delete(User $user, Event $event)
    {
        return $user->id === $event->user_id; 
    }

    public function view(User $user, Event $event)
    {
        return true; 
    }
}
