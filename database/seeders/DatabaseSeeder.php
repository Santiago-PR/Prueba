<?php

namespace Database\Seeders;

use App\Models\Categorias;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
    
        ]);/* aca ponemos todos los Seeders que creamos para que se corranen el run */
        
        User::factory(10)->create();/* con esto creamos 10 usuarios de prueba usando la factory que son datos aleatorios creados con librerias */
        Categorias::factory(100)->create();/* con esto creamos 100 categorias de prueba usando la factory que son datos aleatorios creados con librerias */
    }
}
