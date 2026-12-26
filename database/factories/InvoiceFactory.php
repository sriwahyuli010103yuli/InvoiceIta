<?php

namespace Database\Factories;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Services\TerbilangService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $invoiceDate = now();
        $terminDays = 14;
        $subtotal = 5_000_000;
        $ppn = (int) round($subtotal * 0.011);
        $totalTagihan = $subtotal + $ppn;
        $pph23 = (int) round($subtotal * 0.02);
        $grandTotal = $totalTagihan - $pph23;

        return [
            'uuid' => (string) Str::uuid(),
            'invoice_number' => 'DPS-INV-'.strtoupper(Str::random(6)).'-'.fake()->unique()->numberBetween(100, 999),
            'status' => InvoiceStatus::BelumLunas,
            'customer_name' => 'PT '.strtoupper(fake()->company()),
            'customer_address' => fake()->address(),
            'customer_code' => 'CUST-'.str_pad((string) fake()->numberBetween(1, 99), 3, '0', STR_PAD_LEFT),
            'invoice_date' => $invoiceDate->toDateString(),
            'termin_days' => $terminDays,
            'due_date' => $invoiceDate->copy()->addDays($terminDays)->toDateString(),
            'company_name' => 'PT. TADULAKO AWAL KREASI',
            'company_tagline' => 'Logistik cerdas, bisnis lancar',
            'company_address' => 'Jl. Andi Mappainga No. 58N Tamalate, Kec. Barombong, Sulawesi Selatan',
            'bank_name' => 'Bank Central Asia (BCA)',
            'bank_account' => '7327300006',
            'bank_account_name' => 'TADULAKO AWAL KREASI PT',
            'payment_note' => 'Mohon cantumkan nomor invoice pada berita transfer. Bukti potong PPh 23 mohon dikirimkan ke kami.',
            'use_ppn' => true,
            'ppn_rate' => 1.10,
            'use_pph23' => true,
            'pph23_rate' => 2.00,
            'subtotal_dpp' => $subtotal,
            'ppn_amount' => $ppn,
            'total_tagihan' => $totalTagihan,
            'pph23_amount' => $pph23,
            'grand_total' => $grandTotal,
            'terbilang' => TerbilangService::rupiah($grandTotal),
            'signer_name' => 'itha ( Finance )',
            'include_signature' => true,
            'include_stamp' => true,
            'footer_text' => 'Terima kasih atas kepercayaan Anda menggunakan layanan PT. TADULAKO AWAL KREASI.',
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => InvoiceStatus::Lunas,
        ]);
    }
}
