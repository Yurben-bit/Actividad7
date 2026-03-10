<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Curso;

class CursoFactory extends Factory
{
    protected $model = Curso::class;

    public function definition(): array
    {
        return [
            'titulo' => $this->faker->sentence(3),
            'cover' => $this->faker->imageUrl(640,480,'technology'),
            'contenido' => $this->faker->paragraph(),
            'didactic_material' => $this->faker->word,
            'robotics_kit' => $this->faker->randomElement([
                'StarterKit',
                'Educational Robotics Kit',
                'Kit5'
            ]),
        ];
    }
}