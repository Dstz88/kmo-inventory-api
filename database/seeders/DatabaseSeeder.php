<?php

namespace Database\Seeders;

use App\Models\User;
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
        $users = [
            [
                'name' => 'Admin ISBN',
                'username' => 'admin_isbn',
                'email' => 'isbn@kmo.local',
                'password' => 'password123',
                'role' => 'admin_isbn',
                'is_active' => true,
            ],
            [
                'name' => 'Admin Operasional',
                'username' => 'admin_ops',
                'email' => 'ops@kmo.local',
                'password' => 'password123',
                'role' => 'admin_operasional',
                'is_active' => true,
            ],
            [
                'name' => 'Staf Gudang',
                'username' => 'gudang',
                'email' => 'gudang@kmo.local',
                'password' => 'password123',
                'role' => 'staf_gudang',
                'is_active' => true,
            ],
            [
                'name' => 'Manajer Operasional',
                'username' => 'manajemen',
                'email' => 'manajemen@kmo.local',
                'password' => 'password123',
                'role' => 'manajemen',
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['username' => $userData['username']],
                $userData,
            );
        }

        $this->call(BookSeeder::class);
    }
}
