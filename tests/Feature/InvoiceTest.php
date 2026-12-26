<?php

namespace Tests\Feature;

use App\Enums\InvoiceStatus;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_invoice_index_and_create_pages_render(): void
    {
        $invoice = Invoice::factory()->create();

        $this->get(route('invoices.index'))
            ->assertOk()
            ->assertSee($invoice->invoice_number);

        $this->get(route('invoices.create'))
            ->assertOk()
            ->assertSee('Buat Invoice Baru');
    }

    public function test_creating_invoice_calculates_taxes_due_date_terbilang_and_saves_customer(): void
    {
        $response = $this->post(route('invoices.store'), [
            'invoice_number' => 'DPS-PETRA-2612-CUST007-INV 008',
            'status' => InvoiceStatus::BelumLunas->value,
            'customer_name' => 'PT PANCARAN ENERGI TRANSPORTASI',
            'customer_address' => 'Jl. Tanah Merdeka No.20A, Jakarta Utara',
            'customer_code' => 'CUST-007',
            'save_customer' => '1',
            'invoice_date' => '2026-12-25',
            'termin_days' => 14,
            'company_name' => 'PT. TADULAKO AWAL KREASI',
            'company_tagline' => 'Logistik cerdas, bisnis lancar',
            'company_address' => 'Jl. Andi Mappainga No. 58N Sulawesi Selatan',
            'bank_name' => 'Bank Central Asia (BCA)',
            'bank_account' => '7327300006',
            'bank_account_name' => 'TADULAKO AWAL KREASI PT',
            'payment_note' => 'Mohon cantumkan nomor invoice.',
            'use_ppn' => '1',
            'ppn_rate' => 1.1,
            'use_pph23' => '1',
            'pph23_rate' => 2.0,
            'signer_name' => 'itha ( Finance )',
            'include_signature' => '1',
            'include_stamp' => '1',
            'footer_text' => 'Terima kasih.',
            'submit_action' => 'download',
            'items' => [
                [
                    'order_date' => '2026-11-24',
                    'order_number' => 'ORD-DPS-2611-CUST007-003',
                    'customer_label' => 'PT PANCARAN ENERGI TRANSPORTASI',
                    'customer_receipt_number' => 'DB261120004 / 1669/ZL-INDO/PARTS/XI/2026',
                    'origin' => 'Jakarta',
                    'destination' => 'Manado',
                    'collie' => 3,
                    'weight_kg' => 1004,
                    'amount' => 7_530_000,
                    'unbilled_age_days' => null,
                ],
            ],
        ]);

        $invoice = Invoice::query()->where('invoice_number', 'DPS-PETRA-2612-CUST007-INV 008')->firstOrFail();

        $response->assertRedirect(route('invoices.show', $invoice));
        $response->assertSessionHas('trigger_pdf_download', true);

        $this->assertSame(7_530_000, $invoice->subtotal_dpp);
        $this->assertSame(82_830, $invoice->ppn_amount);
        $this->assertSame(7_612_830, $invoice->total_tagihan);
        $this->assertSame(150_600, $invoice->pph23_amount);
        $this->assertSame(7_462_230, $invoice->grand_total);
        $this->assertSame('2027-01-08', $invoice->due_date->toDateString());
        $this->assertSame('Tujuh juta empat ratus enam puluh dua ribu dua ratus tiga puluh rupiah', $invoice->terbilang);
        $this->assertSame(31, $invoice->items->first()->unbilled_age_days);
        $this->assertDatabaseHas(Customer::class, ['code' => 'CUST-007', 'name' => 'PT PANCARAN ENERGI TRANSPORTASI']);
    }

    public function test_pdf_endpoint_returns_valid_pdf_document(): void
    {
        $invoice = Invoice::factory()->create();
        $invoice->items()->create([
            'sort_order' => 0,
            'order_date' => '2026-11-24',
            'order_number' => 'ORD-TEST-001',
            'customer_label' => 'PT TEST',
            'customer_receipt_number' => 'RESI-001',
            'origin' => 'Jakarta',
            'destination' => 'Manado',
            'collie' => 2,
            'weight_kg' => 150,
            'amount' => 5_000_000,
            'unbilled_age_days' => 10,
        ]);

        $response = $this->get(route('invoices.pdf', $invoice));

        $response->assertOk();
        $this->assertSame('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_can_toggle_invoice_status_and_update_invoice(): void
    {
        $invoice = Invoice::factory()->create([
            'status' => InvoiceStatus::BelumLunas,
        ]);

        $this->patch(route('invoices.toggle-status', $invoice))
            ->assertRedirect();

        $this->assertSame(InvoiceStatus::Lunas, $invoice->fresh()->status);

        $this->put(route('invoices.update', $invoice), [
            'invoice_number' => $invoice->invoice_number,
            'status' => InvoiceStatus::Lunas->value,
            'customer_name' => 'PT UPDATED',
            'customer_address' => 'Alamat Baru',
            'customer_code' => 'CUST-999',
            'invoice_date' => '2026-12-25',
            'termin_days' => 30,
            'company_name' => 'PT. TADULAKO AWAL KREASI',
            'company_tagline' => 'Logistik cerdas, bisnis lancar',
            'company_address' => 'Sulawesi Selatan',
            'bank_name' => 'BCA',
            'bank_account' => '7327300006',
            'bank_account_name' => 'TADULAKO AWAL KREASI PT',
            'use_ppn' => null,
            'ppn_rate' => 1.1,
            'use_pph23' => null,
            'pph23_rate' => 2.0,
            'signer_name' => 'itha ( Finance )',
            'include_signature' => '1',
            'include_stamp' => '1',
            'items' => [
                [
                    'order_date' => '2026-12-20',
                    'order_number' => 'ORD-NEW-1',
                    'customer_label' => 'PT UPDATED',
                    'origin' => 'Surabaya',
                    'destination' => 'Makassar',
                    'collie' => 4,
                    'weight_kg' => 250,
                    'amount' => 2_000_000,
                ],
            ],
        ])->assertRedirect(route('invoices.show', $invoice));

        $fresh = $invoice->fresh();
        $this->assertSame(2_000_000, $fresh->subtotal_dpp);
        $this->assertSame(0, $fresh->ppn_amount);
        $this->assertSame(0, $fresh->pph23_amount);
        $this->assertSame(2_000_000, $fresh->grand_total);
    }
}
