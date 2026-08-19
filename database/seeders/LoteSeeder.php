<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LoteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('lotes')->insert([
            ['quadra' => '01', 'lote' => 'Lote 01', 'lote_num' => 1, 'status_lote' => 'Disponível'],
            ['quadra' => '01', 'lote' => 'Lote 02', 'lote_num' => 2, 'status_lote' => 'Reservado']
        ]);
    }
}