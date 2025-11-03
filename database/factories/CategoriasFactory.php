<?php

namespace Database\Factories;

use App\Models\Categorias;
use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Categorias>
 */
class CategoriasFactory extends Factory
{
    protected $model = Categorias::class;

    public function definition(): array
    {
        return [
            'titulo' => fake()->sentence(),
            'contenido' => fake()->text(1000),
            'published_at' => fake()->dateTime(),
        ];
    }
}
