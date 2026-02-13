<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Participant;
use Illuminate\Auth\Access\HandlesAuthorization;

class ParticipantPolicy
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


    public function update(User $user, Participant $participant)
    {
        return $user->id === $participant->event->user_id;
    }

    public function delete(User $user, Participant $participant)
    {
        return $user->id === $participant->event->user_id;
    }

    public function view(User $user, Participant $participant)
    {
        return true;
    }
}
