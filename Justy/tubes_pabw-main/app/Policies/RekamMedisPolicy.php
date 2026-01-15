<?php

namespace App\Policies;

use App\Models\RekamMedis;
use App\Models\User;

class RekamMedisPolicy
{
    public function view(User $user, RekamMedis $rekam)
    {
        if ($user->role !== 'patient') return true;
        return $user->id === $rekam->patient_id;
    }

    public function create(User $user)
    {
        return $user->role !== 'patient';
    }

    public function update(User $user, RekamMedis $rekam)
    {
        return $user->role !== 'patient';
    }
}
