<?php

namespace Database\Factories;

use App\Models\Owner;
use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    protected $model = Property::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['apartment', 'house', 'commercial', 'studio'];
        $type = fake()->randomElement($types);

        return [
            'owner_id' => Owner::factory(),
            'code' => 'IMO-'.fake()->unique()->numberBetween(100, 999),
            'title' => fake()->randomElement([
                'Apartamento Moderno com Varanda Gourmet',
                'Casa Ampla em Condomínio Fechado',
                'Studio Mobiliado Próximo ao Metrô',
                'Sala Comercial Centro Executivo',
                'Cobertura Duplex com Vista Panorâmica',
                'Sobrado Reformado com Quintal',
            ]),
            'type' => $type,
            'address' => fake()->streetName(),
            'number' => (string) fake()->buildingNumber(),
            'complement' => fake()->randomElement(['Apto 101', 'Apto 42', 'Bloco B', 'Conjunto 302', null]),
            'neighborhood' => fake()->randomElement(['Jardins', 'Pinheiros', 'Moema', 'Bela Vista', 'Vila Mariana', 'Perdizes', 'Brooklin']),
            'city' => 'São Paulo',
            'state' => 'SP',
            'zip_code' => fake()->numerify('0####-###'),
            'bedrooms' => fake()->numberBetween(1, 4),
            'bathrooms' => fake()->numberBetween(1, 3),
            'parking_spaces' => fake()->numberBetween(0, 2),
            'area_sqm' => fake()->randomFloat(2, 35, 220),
            'suggested_rent' => fake()->randomFloat(2, 1500, 8500),
            'condo_fee' => fake()->randomFloat(2, 300, 1500),
            'iptu_fee' => fake()->randomFloat(2, 80, 500),
            'status' => 'available',
            'description' => fake()->paragraph(),
        ];
    }
}
