<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class user_seed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'npm' => 5520124001,
                'username' => 'Nanda_maulana',
                'first_name' => 'Nanda',
                'last_name' => 'Maulana',
                'email' => 'nanda.maulana@example.com',
                'password' => Hash::make('password123'),
            ]
        ];

        foreach ($users as $user) {
            \App\Models\User::create($user);
        }
    }
}
