<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\RentalContract;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RentalContract>
 */
class RentalContractFactory extends Factory
{
    protected $model = RentalContract::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-6 months', 'now');
        $endDate = (clone $startDate)->modify('+12 months');

        return [
            'contract_number' => 'CTR-'.fake()->unique()->numerify('2026-####'),
            'property_id' => Property::factory(),
            'tenant_id' => Tenant::factory(),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'due_day' => fake()->randomElement([5, 10, 15, 20]),
            'rent_amount' => fake()->randomFloat(2, 1800, 7500),
            'condo_amount' => fake()->randomFloat(2, 350, 1200),
            'iptu_amount' => fake()->randomFloat(2, 100, 450),
            'admin_fee_percentage' => 10.00,
            'guarantee_type' => fake()->randomElement(['deposit', 'guarantor', 'insurance']),
            'guarantee_details' => 'Garantia contratual regularizada conforme lei do inquilinato.',
            'status' => 'active',
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
