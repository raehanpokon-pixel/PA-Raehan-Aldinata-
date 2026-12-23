<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /** Akun demo untuk tiga role; gunakan hanya pada lingkungan pengembangan. */
    public function run(): void
    {
        $users = [
            ['name' => 'Administrator Sekolah', 'email' => 'admin@sekolah.sch.id', 'role' => 'admin', 'password' => 'Admin123!'],
            ['name' => 'Guru Demo', 'email' => 'guru@sekolah.sch.id', 'role' => 'guru', 'password' => 'Guru123!'],
            ['name' => 'Pengguna Demo', 'email' => 'user@sekolah.sch.id', 'role' => 'user', 'password' => 'User123!'],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'role' => $data['role'],
                    'password' => Hash::make($data['password']),
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
