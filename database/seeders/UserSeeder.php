<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
public function run()
{
    $users = [
        [
            'name' => 'Amjad',
            'email' => 'test@example.com',
            'password' => 'password123',
        ],
        [
            'name' => 'John',
            'email' => 'john@example.com',
            'password' => '12345678',
        ],
        [
            'name' => 'Sara',
            'email' => 'sara@example.com',
            'password' => 'password123',
        ],
    ];

    foreach ($users as $user) {
        User::updateOrCreate(
            ['email' => $user['email']],
            [
                'name' => $user['name'],
                'password' => Hash::make($user['password']),
            ]
        );
    }
}
}
