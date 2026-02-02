<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([
            "name"=>"Dilshod",
            "email"=>"Dilshod95@gmail.com",
            "password"=>hash::make("secret"),
          ]);
        $user->roles()->attach([1, 3]);

        $user2 = User::create([
            "name"=>"John",
            "email"=>"Dild95@gmail.com",
            "password"=>hash::make("secret"),
          ]);
        $user2->roles()->attach([2]);
    }
}
