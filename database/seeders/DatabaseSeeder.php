<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\ItemCategories;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        User::truncate();

        User::create([
            'full_name' => 'Admin the FullName',
            'email' => 'admin@gmail.com',
            'mobile_number' => '081111111',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'full_name' => 'Normal User the FullName',
            'email' => 'user@gmail.com',
            'mobile_number' => '081111110',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        ItemCategories::Create(
        ['category' => 'Office Furniture'],
    );

        ItemCategories::Create(
        ['category' => 'Laptop Equipment'],
    );

    }
}
