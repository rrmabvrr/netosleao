<?php

namespace Database\Factories;

use App\Models\Owner;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Owner>
 */
class OwnerFactory extends Factory
{
    protected $model = Owner::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('(11) 9####-####'),
            'document' => fake()->numerify('###.###.###-##'),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => 'SP',
            'zip_code' => fake()->numerify('#####-###'),
            'bank_name' => fake()->randomElement(['Banco do Brasil', 'Itaú', 'Bradesco', 'Santander', 'Nubank']),
            'bank_agency' => fake()->numerify('####'),
            'bank_account' => fake()->numerify('#####-#'),
            'pix_key' => fake()->safeEmail(),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
