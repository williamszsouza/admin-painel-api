<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Vendas;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        

         \App\Models\User::create([
             'name' => 'admin',
             'email' => 'admin@email.com',
             'password' => 'admin',
         ])
         ->factory(50)->create();
         Vendas::factory(50)->create();

    }
}
