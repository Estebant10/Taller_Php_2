<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product; // <-- 1. Importar la clase Product
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 3. AGREGAR: Crear 20 registros falsos de productos
        Product::factory()->count(20)->create(); 
    }
}
