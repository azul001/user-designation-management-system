<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperUserSeeder extends Seeder
{
    /**
     * Seed the application's super user.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'super@gmail.com'],
            [
                'name' => 'Super Admin',
                'contact_number' => '000000000',
                'alternative_contact_number' => null,
                'address' => null,
                'designation_id' => null,
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('Super@123'),
            ]
        );
    }
}
