<?php

namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->word . ' Service',
            'duration' => $this->faker->randomElement([30, 45, 60, 90]),
            'price' => $this->faker->randomFloat(2, 10, 100),
        ];
    }
}
