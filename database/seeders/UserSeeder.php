<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Mohit',
            'email' => 'mohittrivedi777@gmail.com',
            'password' => Hash::make('mohit27trivedi2002'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'johndoe@email.com',
            'password' => Hash::make('customer'),
            'is_admin' => false,
        ]);
    }
}