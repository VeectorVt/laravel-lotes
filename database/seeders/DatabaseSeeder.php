<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cria um usuário para testarmos o login
        \App\Models\User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@teste.com',
            'password' => bcrypt('123456'),
        ]);

        // Chama seus lotes
        $this->call([
            LoteSeeder::class,
        ]);
    }
}