<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Speaker;
use Illuminate\Auth\Access\HandlesAuthorization;

class SpeakerPolicy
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

    public function update(User $user, Speaker $speaker)
    {
        
        return true;
    }


    public function delete(User $user, Speaker $speaker)
    {
        return true;
    }

    public function view(User $user, Speaker $speaker)
    {
        return true;
    }
}
