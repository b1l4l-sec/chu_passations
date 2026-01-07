<?php

namespace Database\Factories;

use App\Models\Passation;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Passation>
 */
class PassationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'nom_patient' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'cin' => fake()->optional()->numerify('########'),
            'ip' => fake()->optional()->ipv4(),
            'description' => fake()->optional()->paragraph(),
            'date_passation' => now(),
            'user_id' => User::factory(),
            'salle_id' => Salle::factory(),
        ];
    }
}