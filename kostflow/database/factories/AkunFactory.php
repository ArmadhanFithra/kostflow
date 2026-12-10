<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Akun>
 */
class AkunFactory extends Factory
{
    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(),
            'password' => 'rahasia123',
            'role' => 'penghuni',
            'no_whatsapp' => '0812-'.fake()->numerify('####-####'),
        ];
    }

    public function pemilik(): static
    {
        return $this->state(['role' => 'pemilik']);
    }
}
