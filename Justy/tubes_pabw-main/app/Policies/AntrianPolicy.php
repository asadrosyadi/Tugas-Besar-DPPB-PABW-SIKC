<?php

namespace App\Policies;

use App\Models\Antrian;
use App\Models\User;

class AntrianPolicy
{
    public function view(User $user, Antrian $antrian)
    {
        if ($user->role !== 'patient') return true;
        return $user->id === $antrian->user_id;
    }

    public function create(User $user)
    {
        return $user !== null; // harus login
    }

    public function update(User $user, Antrian $antrian)
    {
        if ($user->role !== 'patient') return true;
        return $user->id === $antrian->user_id;
    }
}
