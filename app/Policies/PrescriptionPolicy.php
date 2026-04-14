<?php

namespace App\Policies;

use App\Models\Prescription;
use App\Models\User;

class PrescriptionPolicy
{
    public function view(User $user, Prescription $prescription): bool
    {
        return $user->id === $prescription->doctor_id || $user->isPharmacist();
    }

    public function update(User $user, Prescription $prescription): bool
    {
        return $user->id === $prescription->doctor_id && $prescription->canBeModified();
    }

    public function delete(User $user, Prescription $prescription): bool
    {
        return $user->id === $prescription->doctor_id;
    }
}
