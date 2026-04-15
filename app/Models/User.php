<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_DOCTOR = 'doctor';

    public const ROLE_PHARMACIST = 'pharmacist';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get all examinations created by this doctor
     */
    public function examinations(): HasMany
    {
        return $this->hasMany(Examination::class, 'doctor_id');
    }

    /**
     * Get all prescriptions created by this doctor
     */
    public function prescriptionsAsDoctor(): HasMany
    {
        return $this->hasMany(Prescription::class, 'doctor_id');
    }

    /**
     * Get all prescriptions served by this pharmacist
     */
    public function prescriptionsAsPharmacist(): HasMany
    {
        return $this->hasMany(Prescription::class, 'pharmacist_id');
    }

    /**
     * Get all payments processed by this pharmacist
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'pharmacist_id');
    }

    /**
     * Check if user is a doctor
     */
    public function isDoctor(): bool
    {
        return $this->role === self::ROLE_DOCTOR;
    }

    /**
     * Check if user is a pharmacist
     */
    public function isPharmacist(): bool
    {
        return $this->role === self::ROLE_PHARMACIST;
    }
}
