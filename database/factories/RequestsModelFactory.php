<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\RequestsModel>
 */
class RequestsModelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'FName' => $this->faker->firstName(),
            'Email' => $this->faker->unique()->safeEmail(),
            'Subject' => $this->faker->sentence(),
            'Message' => $this->faker->paragraph(),
        ];
    }
}
