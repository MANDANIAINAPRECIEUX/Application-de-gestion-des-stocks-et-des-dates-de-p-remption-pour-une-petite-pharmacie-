<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Créer le compte administrateur initial.
     */
    public function run(): void
    {
        User::updateOrCreate(
            [
                'email' => 'admin@pharmacie.com',
            ],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('Admin@12345'),
                'role' => 'ADMIN',
            ]
        );
    }
}
