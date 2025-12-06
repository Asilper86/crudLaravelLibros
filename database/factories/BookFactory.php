<?php

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $autores = Author::all();
        return [
            'titulo'=>fake()->unique()->sentence(5, true),
            'resumen'=>fake()->text(),
            'editorial'=>fake()->randomElement(['Editorial 1', 'Editorial 2', 'Editorial 3']),
            'valoracion'=>fake()->randomElement(['Buena', 'Mala', 'Regular']),
            'autor_id'=> $autores->random()->id
        ];
    }
}
