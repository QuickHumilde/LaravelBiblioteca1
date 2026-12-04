<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        DB::table('generos')->insertOrIgnore([
            ['nombre' => 'Novela', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Poesía', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Teatro', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Ensayo', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Cómic', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Ciencia ficción', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Divulgación científica', 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Informática', 'created_at' => now(), 'updated_at' => now()],
        ]);

    }    
}