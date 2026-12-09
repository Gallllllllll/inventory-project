<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@ptik.test'],
            ['name' => 'Admin Lab', 'password' => Hash::make('password')]
        );
        $admin->assignRole('admin');

        $aslab = User::firstOrCreate(
            ['email' => 'aslab@ptik.test'],
            ['name' => 'Asisten Lab', 'password' => Hash::make('password')]
        );
        $aslab->assignRole('aslab');
    }
}