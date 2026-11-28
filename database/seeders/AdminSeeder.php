<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Akun Admin pertama dibuat lewat Seeder (Admin tidak bisa register).
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@jahitkan.test'],
            [
                'name'     => 'Admin Bara',
                'password' => Hash::make('admin12345'),
                'role'     => 'Admin',
            ]
        );
    }
}
