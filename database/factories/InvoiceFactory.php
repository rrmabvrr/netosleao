<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\RentalContract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $rent = fake()->randomFloat(2, 2000, 6000);
        $condo = fake()->randomFloat(2, 300, 900);
        $iptu = fake()->randomFloat(2, 90, 350);
        $total = $rent + $condo + $iptu;
        $adminFee = $rent * 0.10;
        $ownerPayout = $rent - $adminFee;

        $dueDate = fake()->dateTimeBetween('-2 months', '+1 month');

        return [
            'rental_contract_id' => RentalContract::factory(),
            'invoice_number' => 'FAT-'.fake()->unique()->numerify('2026-######'),
            'reference_month' => fake()->randomElement(['2026-09', '2026-10', '2026-11']),
            'due_date' => $dueDate->format('Y-m-d'),
            'rent_amount' => $rent,
            'condo_amount' => $condo,
            'iptu_amount' => $iptu,
            'other_fees' => 0,
            'discount' => 0,
            'late_fee' => 0,
            'total_amount' => $total,
            'status' => 'pending',
            'owner_payout_amount' => $ownerPayout,
            'owner_payout_status' => 'pending',
        ];
    }
}
