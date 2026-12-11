<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tenant>
 */
class TenantFactory extends Factory
{
    protected $model = Tenant::class;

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
            'profession' => fake()->randomElement(['Engenheiro(a)', 'Advogado(a)', 'Médico(a)', 'Analista de Sistemas', 'Professor(a)', 'Empresário(a)', 'Designer']),
            'monthly_income' => fake()->randomFloat(2, 3500, 25000),
            'emergency_contact' => fake()->name(),
            'emergency_phone' => fake()->numerify('(11) 9####-####'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
