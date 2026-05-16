<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'Admin the FullName',
            'email' => 'admin@gmail.com',
            'mobile_number' => '081111111',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Normal User the FullName',
            'email' => 'user@gmail.com',
            'mobile_number' => '081111110',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

    }
}
