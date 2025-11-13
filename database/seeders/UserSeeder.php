<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            "name"=>"admin USer",
            "email"=>"admin@example.com",
            "password"=>Hash::make('password'),
            "role"=>"admin"
        ]);

        User::create([
            "name"=>"Normal USer",
            "email"=>"user@example.com",
            "password"=>Hash::make('password'),
            "role"=>"user"
        ]);

        User::create([
            "name"=>"Support Agent",
            "email"=>"agent@example.com",
            "password"=>Hash::make('password'),
            "role"=>"agent"
        ]);
    }
}
