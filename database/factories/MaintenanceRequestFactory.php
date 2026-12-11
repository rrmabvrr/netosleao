<?php

namespace Database\Factories;

use App\Models\MaintenanceRequest;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MaintenanceRequest>
 */
class MaintenanceRequestFactory extends Factory
{
    protected $model = MaintenanceRequest::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'title' => fake()->randomElement([
                'Vazamento na pia da cozinha',
                'Troca de disjuntor do chuveiro',
                'Vistoria de entrada do inquilino',
                'Reparo na fechadura eletrônica',
                'Infiltração no teto do banheiro',
                'Pintura preventiva de paredes',
            ]),
            'type' => fake()->randomElement(['repair', 'inspection_entry', 'routine']),
            'description' => fake()->sentence(12),
            'estimated_cost' => fake()->randomFloat(2, 150, 1200),
            'actual_cost' => null,
            'paid_by' => fake()->randomElement(['owner', 'tenant']),
            'status' => fake()->randomElement(['open', 'in_progress', 'completed']),
            'scheduled_date' => fake()->dateTimeBetween('now', '+15 days')->format('Y-m-d'),
        ];
    }
}
