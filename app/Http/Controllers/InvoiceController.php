<?php

namespace App\Http\Controllers;

use App\Enums\InvoiceStatus;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Customer;
use App\Models\Invoice;
use App\Services\InvoiceCalculationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceCalculationService $calculator,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $statusFilter = (string) $request->string('status', 'all');

        $invoicesQuery = Invoice::query()
            ->withCount('items')
            ->latest('invoice_date')
            ->latest('id');

        if ($search !== '') {
            $invoicesQuery->where(function ($query) use ($search): void {
                $query->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_code', 'like', "%{$search}%");
            });
        }

        if ($statusFilter !== '' && $statusFilter !== 'all') {
            $invoicesQuery->where('status', $statusFilter);
        }

        $invoices = $invoicesQuery->paginate(12)->withQueryString();

        $stats = [
            'total_count' => Invoice::query()->count(),
            'unpaid_count' => Invoice::query()->where('status', InvoiceStatus::BelumLunas->value)->count(),
            'unpaid_total' => (int) Invoice::query()->where('status', InvoiceStatus::BelumLunas->value)->sum('grand_total'),
            'paid_total' => (int) Invoice::query()->where('status', InvoiceStatus::Lunas->value)->sum('grand_total'),
        ];

        return view('invoices.index', [
            'invoices' => $invoices,
            'stats' => $stats,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function create(Request $request): View
    {
        $customers = Customer::query()->orderBy('name')->get();
        $duplicateFrom = $request->filled('duplicate')
            ? Invoice::query()->with('items')->find($request->integer('duplicate'))
            : null;

        $defaults = $this->defaultInvoiceAttributes($duplicateFrom);

        return view('invoices.form', [
            'invoice' => null,
            'defaults' => $defaults,
            'customers' => $customers,
            'statuses' => InvoiceStatus::cases(),
            'assets' => $this->previewAssetUrls(),
        ]);
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $invoice = $this->persistInvoice(new Invoice, $request->validated());

        return $this->redirectAfterSave($invoice, $request);
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load('items');

        return view('invoices.show', [
            'invoice' => $invoice,
            'assets' => $this->pdfAssetDataUris(),
        ]);
    }

    public function edit(Invoice $invoice): View
    {
        $invoice->load('items');
        $customers = Customer::query()->orderBy('name')->get();

        return view('invoices.form', [
            'invoice' => $invoice,
            'defaults' => $this->defaultInvoiceAttributes(),
            'customers' => $customers,
            'statuses' => InvoiceStatus::cases(),
            'assets' => $this->previewAssetUrls(),
        ]);
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice): RedirectResponse
    {
        $invoice = $this->persistInvoice($invoice, $request->validated());

        return $this->redirectAfterSave($invoice, $request);
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $number = $invoice->invoice_number;
        $invoice->delete();

        return redirect()
            ->route('invoices.index')
            ->with('success', "Invoice {$number} berhasil dihapus.");
    }

    public function toggleStatus(Invoice $invoice): RedirectResponse
    {
        $nextStatus = $invoice->status === InvoiceStatus::Lunas
            ? InvoiceStatus::BelumLunas
            : InvoiceStatus::Lunas;

        $invoice->update(['status' => $nextStatus]);

        return back()->with('success', "Status invoice {$invoice->invoice_number} diubah menjadi {$nextStatus->label()}.");
    }

    public function pdf(Request $request, Invoice $invoice): Response
    {
        $invoice->load('items');

        $pdf = Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice,
            'assets' => $this->pdfAssetDataUris(),
        ])->setPaper('a4', 'portrait');

        if ($request->boolean('inline')) {
            return $pdf->stream($invoice->pdf_filename);
        }

        return $pdf->download($invoice->pdf_filename);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function persistInvoice(Invoice $invoice, array $validated): Invoice
    {
        return DB::transaction(function () use ($invoice, $validated): Invoice {
            $usePpn = (bool) ($validated['use_ppn'] ?? false);
            $usePph23 = (bool) ($validated['use_pph23'] ?? false);
            $ppnRate = (float) $validated['ppn_rate'];
            $pph23Rate = (float) $validated['pph23_rate'];
            $terminDays = (int) $validated['termin_days'];
            $invoiceDate = (string) $validated['invoice_date'];

            /** @var array<int, array<string, mixed>> $itemsInput */
            $itemsInput = $validated['items'];

            $calculated = $this->calculator->calculate(
                items: $itemsInput,
                invoiceDate: $invoiceDate,
                terminDays: $terminDays,
                usePpn: $usePpn,
                ppnRate: $ppnRate,
                usePph23: $usePph23,
                pph23Rate: $pph23Rate,
            );

            $customerId = $validated['customer_id'] ?? null;

            if (($validated['save_customer'] ?? false) && filled($validated['customer_code'])) {
                $customer = Customer::query()->updateOrCreate(
                    ['code' => trim((string) $validated['customer_code'])],
                    [
                        'name' => trim((string) $validated['customer_name']),
                        'short_name' => trim((string) $validated['customer_name']),
                        'address' => trim((string) $validated['customer_address']),
                        'default_termin_days' => $terminDays,
                        'default_ppn_rate' => $ppnRate,
                        'default_pph23_rate' => $pph23Rate,
                    ],
                );
                $customerId = $customer->id;
            }

            $terbilangOverride = trim((string) ($validated['terbilang_override'] ?? ''));

            $invoice->fill([
                'invoice_number' => trim((string) $validated['invoice_number']),
                'status' => $validated['status'],
                'customer_id' => $customerId,
                'customer_name' => trim((string) $validated['customer_name']),
                'customer_address' => trim((string) $validated['customer_address']),
                'customer_code' => filled($validated['customer_code'] ?? null) ? trim((string) $validated['customer_code']) : null,
                'invoice_date' => $invoiceDate,
                'termin_days' => $terminDays,
                'due_date' => $calculated['due_date'],
                'company_name' => trim((string) $validated['company_name']),
                'company_tagline' => trim((string) $validated['company_tagline']),
                'company_address' => trim((string) $validated['company_address']),
                'bank_name' => trim((string) $validated['bank_name']),
                'bank_account' => trim((string) $validated['bank_account']),
                'bank_account_name' => trim((string) $validated['bank_account_name']),
                'payment_note' => $validated['payment_note'] ?? null,
                'use_ppn' => $usePpn,
                'ppn_rate' => $ppnRate,
                'use_pph23' => $usePph23,
                'pph23_rate' => $pph23Rate,
                'subtotal_dpp' => $calculated['subtotal_dpp'],
                'ppn_amount' => $calculated['ppn_amount'],
                'total_tagihan' => $calculated['total_tagihan'],
                'pph23_amount' => $calculated['pph23_amount'],
                'grand_total' => $calculated['grand_total'],
                'terbilang' => $terbilangOverride !== '' ? $terbilangOverride : $calculated['terbilang'],
                'signer_name' => trim((string) $validated['signer_name']),
                'include_signature' => (bool) ($validated['include_signature'] ?? false),
                'include_stamp' => (bool) ($validated['include_stamp'] ?? false),
                'footer_text' => $validated['footer_text'] ?? null,
            ]);

            $invoice->save();

            $invoice->items()->delete();
            foreach (array_values($itemsInput) as $index => $item) {
                $orderDate = (string) $item['order_date'];
                $ageDays = isset($item['unbilled_age_days']) && $item['unbilled_age_days'] !== '' && $item['unbilled_age_days'] !== null
                    ? (int) $item['unbilled_age_days']
                    : $this->calculator->calculateUnbilledAgeDays($orderDate, $invoiceDate);

                $invoice->items()->create([
                    'sort_order' => $index,
                    'order_date' => $orderDate,
                    'order_number' => trim((string) $item['order_number']),
                    'customer_label' => trim((string) $item['customer_label']),
                    'customer_receipt_number' => filled($item['customer_receipt_number'] ?? null)
                        ? trim((string) $item['customer_receipt_number'])
                        : null,
                    'origin' => trim((string) $item['origin']),
                    'destination' => trim((string) $item['destination']),
                    'collie' => (int) $item['collie'],
                    'weight_kg' => (float) $item['weight_kg'],
                    'amount' => (int) $item['amount'],
                    'unbilled_age_days' => $ageDays,
                ]);
            }

            return $invoice->fresh('items');
        });
    }

    private function redirectAfterSave(Invoice $invoice, Request $request): RedirectResponse
    {
        $redirect = redirect()->route('invoices.show', $invoice);

        if ($request->input('submit_action') === 'download') {
            return $redirect
                ->with('success', "Invoice {$invoice->invoice_number} berhasil disimpan. File PDF sedang diunduh.")
                ->with('trigger_pdf_download', true);
        }

        return $redirect->with('success', "Invoice {$invoice->invoice_number} berhasil disimpan.");
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultInvoiceAttributes(?Invoice $duplicateFrom = null): array
    {
        $nextSeq = str_pad((string) (Invoice::query()->count() + 1), 3, '0', STR_PAD_LEFT);
        $ym = now()->format('ym');
        $suggestedNumber = "DPS-PETRA-{$ym}-CUST007-INV {$nextSeq}";

        if ($duplicateFrom !== null) {
            return [
                'invoice_number' => $suggestedNumber,
                'status' => InvoiceStatus::BelumLunas->value,
                'customer_id' => $duplicateFrom->customer_id,
                'customer_name' => $duplicateFrom->customer_name,
                'customer_address' => $duplicateFrom->customer_address,
                'customer_code' => $duplicateFrom->customer_code,
                'invoice_date' => now()->toDateString(),
                'termin_days' => $duplicateFrom->termin_days,
                'company_name' => $duplicateFrom->company_name,
                'company_tagline' => $duplicateFrom->company_tagline,
                'company_address' => $duplicateFrom->company_address,
                'bank_name' => $duplicateFrom->bank_name,
                'bank_account' => $duplicateFrom->bank_account,
                'bank_account_name' => $duplicateFrom->bank_account_name,
                'payment_note' => $duplicateFrom->payment_note,
                'use_ppn' => $duplicateFrom->use_ppn,
                'ppn_rate' => $duplicateFrom->ppn_rate,
                'use_pph23' => $duplicateFrom->use_pph23,
                'pph23_rate' => $duplicateFrom->pph23_rate,
                'signer_name' => $duplicateFrom->signer_name,
                'include_signature' => $duplicateFrom->include_signature,
                'include_stamp' => $duplicateFrom->include_stamp,
                'footer_text' => $duplicateFrom->footer_text,
                'items' => $duplicateFrom->items->map(static fn ($item): array => [
                    'order_date' => now()->toDateString(),
                    'order_number' => $item->order_number,
                    'customer_label' => $item->customer_label,
                    'customer_receipt_number' => $item->customer_receipt_number,
                    'origin' => $item->origin,
                    'destination' => $item->destination,
                    'collie' => $item->collie,
                    'weight_kg' => $item->weight_kg,
                    'amount' => $item->amount,
                    'unbilled_age_days' => null,
                ])->all(),
            ];
        }

        return [
            'invoice_number' => $suggestedNumber,
            'status' => InvoiceStatus::BelumLunas->value,
            'customer_id' => null,
            'customer_name' => '',
            'customer_address' => '',
            'customer_code' => '',
            'invoice_date' => now()->toDateString(),
            'termin_days' => 14,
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
            'signer_name' => 'itha ( Finance )',
            'include_signature' => true,
            'include_stamp' => true,
            'footer_text' => 'Terima kasih atas kepercayaan Anda menggunakan layanan PT. TADULAKO AWAL KREASI.',
            'items' => [
                [
                    'order_date' => now()->subDays(7)->toDateString(),
                    'order_number' => '',
                    'customer_label' => '',
                    'customer_receipt_number' => '',
                    'origin' => 'Jakarta',
                    'destination' => 'Manado',
                    'collie' => 1,
                    'weight_kg' => 0,
                    'amount' => 0,
                    'unbilled_age_days' => null,
                ],
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function previewAssetUrls(): array
    {
        return [
            'logo' => asset('images/dps-logo.png'),
            'signature' => asset('images/ttd-itha.png'),
            'stamp' => asset('images/stempel-dps.png'),
        ];
    }

    /**
     * @return array<string, string>
     */
    private function pdfAssetDataUris(): array
    {
        return [
            'logo' => $this->toDataUri(public_path('images/dps-logo.png')),
            'header_bg' => $this->toDataUri(public_path('images/header-bg.png')),
            'header_strip' => $this->toDataUri(public_path('images/header-strip.png')),
            'signature' => $this->toDataUri(public_path('images/ttd-itha.png')),
            'stamp' => $this->toDataUri(public_path('images/stempel-dps.png')),
        ];
    }

    private function toDataUri(string $path): string
    {
        if (! is_file($path)) {
            return '';
        }

        $content = file_get_contents($path);

        if ($content === false) {
            return '';
        }

        return 'data:image/png;base64,'.base64_encode($content);
    }
}
