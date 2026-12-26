<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InvoiceItem>
 */
class InvoiceItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'sort_order' => 0,
            'order_date' => now()->subDays(15)->toDateString(),
            'order_number' => 'ORD-DPS-'.fake()->numerify('####-CUST###-###'),
            'customer_label' => 'PT SAMPLE CUSTOMER',
            'customer_receipt_number' => 'DB'.fake()->numerify('#########'),
            'origin' => 'Jakarta',
            'destination' => 'Manado',
            'collie' => 3,
            'weight_kg' => 500,
            'amount' => 5_000_000,
            'unbilled_age_days' => 15,
        ];
    }
}
