<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Entrada;

class EntradasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {/*
        Entrada::create([
            'user_id' => 1,
            'titulo' => 'Primer entrada',
            'imagen' => 'imagen.jpg',
            'tag' => 'etiqueta1',   
            'contenido' => 'Contenido de la entrada'
        ]);

        Entrada::create([
            'user_id' => 2,
            'titulo' => 'Segundo entrada',
            'imagen' => 'imagen2.jpg',
            'tag' => 'etiqueta2',   
            'contenido' => 'Contenido de la entrada 2'
        ]);*/
        Entrada::factory()->count(100)->create();
    }
}