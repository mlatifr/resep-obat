<?php

namespace App\Policies;

use App\Models\Examination;
use App\Models\User;

class ExaminationPolicy
{
    public function view(User $user, Examination $examination): bool
    {
        return $user->id === $examination->doctor_id || $user->isPharmacist();
    }

    public function update(User $user, Examination $examination): bool
    {
        return $user->id === $examination->doctor_id;
    }

    public function delete(User $user, Examination $examination): bool
    {
        return $user->id === $examination->doctor_id;
    }
}
