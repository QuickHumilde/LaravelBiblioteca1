<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Editorial;

class EditorialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Editorial::create(['nombre' => 'Penguin Random House', 'ciudad' => 'Madrid']);
        Editorial::create(['nombre' => 'Planeta', 'ciudad' => 'Barcelona']);
        Editorial::create(['nombre' => 'Anagrama', 'ciudad' => 'Barcelona']);
        Editorial::create(['nombre' => 'Alianza Editorial', 'ciudad' => 'Madrid']);
        Editorial::create(['nombre' => 'Ediciones SM', 'ciudad' => 'Madrid']);
    }
}
