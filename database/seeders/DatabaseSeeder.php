<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default users
        User::create([
            'name' => 'Dr. Budi Santoso',
            'email' => 'doctor@example.com',
            'password' => bcrypt('password'),
            'role' => 'doctor',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Apt. Siti Nurhaliza',
            'email' => 'pharmacist@example.com',
            'password' => bcrypt('password'),
            'role' => 'pharmacist',
            'email_verified_at' => now(),
        ]);

        // Create sample patients
        Patient::create([
            'nik' => '1234567890123456',
            'name' => 'Andi Wijaya',
            'phone' => '081234567890',
            'email' => 'andi@example.com',
            'gender' => 'male',
            'date_of_birth' => '1990-01-15',
            'address' => 'Jl. Merdeka No. 123, Jakarta',
        ]);

        Patient::create([
            'nik' => '9876543210987654',
            'name' => 'Ratna Dewi',
            'phone' => '082345678901',
            'email' => 'ratna@example.com',
            'gender' => 'female',
            'date_of_birth' => '1992-03-20',
            'address' => 'Jl. Ahmad Yani No. 456, Bandung',
        ]);

        Patient::create([
            'nik' => '1111222233334444',
            'name' => 'Muhammad Reza',
            'phone' => '083456789012',
            'email' => 'reza@example.com',
            'gender' => 'male',
            'date_of_birth' => '1988-07-10',
            'address' => 'Jl. Gatot Subroto No. 789, Surabaya',
        ]);
    }
}

