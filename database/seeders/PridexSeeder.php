<?php

namespace Database\Seeders;
use App\Models\Pridex;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class PridexSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      Pridex::create([
        "name"=>"Dilshod",
        "email"=>"Dilshod95@gmail.com",
        "password"=>hash::make("secret"),
      ]);
    }
}
