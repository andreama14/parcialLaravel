<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'categoria_nombre' => $this->faker->word(),
            'categoria_descripcion' => $this->faker->sentence(),
            'categoria_calificacion' => $this->faker->randomFloat(0, 0, 5), 
            'categoria_estado' => $this->faker->boolean(),
        ];
    }
}
