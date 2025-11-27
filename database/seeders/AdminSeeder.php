<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin1',
            'email' => 'admin1@example.com',
            'password' => bcrypt('password1'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'Admin2',
            'email' => 'admin2@example.com',
            'password' => bcrypt('password2'),
            'is_admin' => true,
        ]);

        User::create([
            'name' => 'Admin3',
            'email' => 'admin3@example.com',
            'password' => bcrypt('password3'),
            'is_admin' => true,
        ]);
    }
}
