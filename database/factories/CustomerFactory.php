<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $company = strtoupper(fake()->company());

        return [
            'code' => 'CUST-'.str_pad((string) fake()->unique()->numberBetween(1, 999), 3, '0', STR_PAD_LEFT),
            'name' => 'PT '.$company,
            'short_name' => 'PT '.$company,
            'address' => fake()->address(),
            'default_termin_days' => 14,
            'default_ppn_rate' => 1.10,
            'default_pph23_rate' => 2.00,
        ];
    }
}
