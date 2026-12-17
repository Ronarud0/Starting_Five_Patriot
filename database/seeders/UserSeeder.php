<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * User dummy untuk testing login.
     *
     * Credentials:
     *   Manager  → username: admin_manager  | password: Manager123!
     *   Pelatih  → username: pelatih_satu   | password: Pelatih123!
     */
    public function run(): void
    {
        // ── Manager ──────────────────────────────────────────────────────────
        User::updateOrCreate(
            ['username' => 'admin_manager'],
            [
                'nama'          => 'Admin Manager',
                'username'      => 'admin_manager',
                'password_hash' => Hash::make('Manager123!'),
                'role'          => 'manager',
            ]
        );

        // ── Pelatih ──────────────────────────────────────────────────────────
        User::updateOrCreate(
            ['username' => 'pelatih_satu'],
            [
                'nama'          => 'Pelatih Satu',
                'username'      => 'pelatih_satu',
                'password_hash' => Hash::make('Pelatih123!'),
                'role'          => 'pelatih',
            ]
        );

        $this->command->info('✅  2 user dummy berhasil dibuat:');
        $this->command->table(
            ['Username', 'Password', 'Role'],
            [
                ['admin_manager', 'Manager123!', 'manager'],
                ['pelatih_satu',  'Pelatih123!', 'pelatih'],
            ]
        );
    }
}
