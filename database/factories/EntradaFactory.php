<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Entrada;
use App\Models\User;



/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Entrada>
 */
class EntradaFactory extends Factory
{   

    protected $model = Entrada::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titulo' => $this->faker->lexify(str_repeat('? ', 20)), //genera un titulo de 20 caracteres aleatorios
            'tag' => $this->faker->word(), //genera una sola palabra para el tag
            'imagen' => $this->faker->word(), //genera una sola palabra para la imagen
            'contenido' => $this->faker->paragraph(), //genera un parrafo para el contenido
            'user_id' => User::inRandomOrder()->first()->id, //obtiene un id aleatorio de la tabla user
        ];
    }
}
    