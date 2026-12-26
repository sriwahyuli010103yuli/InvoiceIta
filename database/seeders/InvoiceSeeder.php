<?php

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use App\Models\Customer;
use App\Models\Invoice;
use App\Services\InvoiceCalculationService;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $customer = Customer::query()->where('code', 'CUST-007')->first();

        $itemsData = [
            [
                'sort_order' => 0,
                'order_date' => '2026-11-24',
                'order_number' => 'ORD-DPS-2611-CUST007-003',
                'customer_label' => 'PT PANCARAN ENERGI TRANSPORTASI',
                'customer_receipt_number' => 'DB261120004 / 1669/ZL-INDO/PARTS/XI/2026',
                'origin' => 'Jakarta',
                'destination' => 'Manado',
                'collie' => 3,
                'weight_kg' => 1004,
                'amount' => 7_530_000,
                'unbilled_age_days' => 31,
            ],
        ];

        $calculator = app(InvoiceCalculationService::class);
        $calculated = $calculator->calculate(
            items: $itemsData,
            invoiceDate: '2026-12-25',
            terminDays: 14,
            usePpn: true,
            ppnRate: 1.10,
            usePph23: true,
            pph23Rate: 2.00,
        );

        $invoice = Invoice::query()->updateOrCreate(
            ['invoice_number' => 'DPS-PETRA-2612-CUST007-INV 008'],
            [
                'status' => InvoiceStatus::BelumLunas,
                'customer_id' => $customer?->id,
                'customer_name' => 'PT PANCARAN ENERGI TRANSPORTASI',
                'customer_address' => 'Jl. Tanah Merdeka No.20A, Kali Baru, Kec. Cilincing, Jkt Utara, Daerah Khusus Ibukota Jakarta 14110',
                'customer_code' => 'CUST-007',
                'invoice_date' => '2026-12-25',
                'termin_days' => 14,
                'due_date' => $calculated['due_date'],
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
                'subtotal_dpp' => $calculated['subtotal_dpp'],
                'ppn_amount' => $calculated['ppn_amount'],
                'total_tagihan' => $calculated['total_tagihan'],
                'pph23_amount' => $calculated['pph23_amount'],
                'grand_total' => $calculated['grand_total'],
                'terbilang' => $calculated['terbilang'],
                'signer_name' => 'itha ( Finance )',
                'include_signature' => true,
                'include_stamp' => true,
                'footer_text' => 'Terima kasih atas kepercayaan Anda menggunakan layanan PT. TADULAKO AWAL KREASI.',
            ],
        );

        $invoice->items()->delete();
        $invoice->items()->createMany($itemsData);
    }
}
