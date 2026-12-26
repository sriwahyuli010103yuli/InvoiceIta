@php
    use App\Enums\InvoiceStatus;

    $isEdit = $invoice !== null;
    $formAction = $isEdit ? route('invoices.update', $invoice) : route('invoices.store');

    $val = static function (string $key, mixed $fallback = '') use ($invoice, $defaults): mixed {
        if (old($key) !== null) {
            return old($key);
        }

        if ($invoice !== null) {
            $attr = $invoice->getAttribute($key);
            if ($attr instanceof \Carbon\CarbonInterface) {
                return $attr->toDateString();
            }
            if ($attr instanceof \BackedEnum) {
                return $attr->value;
            }
            return $attr;
        }

        return $defaults[$key] ?? $fallback;
    };

    $usePpnChecked = old() ? old('use_ppn') !== null : ($invoice?->use_ppn ?? $defaults['use_ppn']);
    $usePph23Checked = old() ? old('use_pph23') !== null : ($invoice?->use_pph23 ?? $defaults['use_pph23']);
    $includeSignatureChecked = old() ? old('include_signature') !== null : ($invoice?->include_signature ?? $defaults['include_signature']);
    $includeStampChecked = old() ? old('include_stamp') !== null : ($invoice?->include_stamp ?? $defaults['include_stamp']);

    $itemsList = old('items');
    if ($itemsList === null) {
        if ($invoice !== null) {
            $itemsList = $invoice->items->map(static fn ($item): array => [
                'order_date' => $item->order_date->toDateString(),
                'order_number' => $item->order_number,
                'customer_label' => $item->customer_label,
                'customer_receipt_number' => $item->customer_receipt_number,
                'origin' => $item->origin,
                'destination' => $item->destination,
                'collie' => $item->collie,
                'weight_kg' => $item->weight_kg,
                'amount' => $item->amount,
                'unbilled_age_days' => $item->unbilled_age_days,
            ])->all();
        } else {
            $itemsList = $defaults['items'];
        }
    }

    $customersJson = $customers->map(static fn ($c): array => [
        'id' => $c->id,
        'code' => $c->code,
        'name' => $c->name,
        'short_name' => $c->short_name ?: $c->name,
        'address' => $c->address,
        'termin_days' => $c->default_termin_days,
        'ppn_rate' => $c->default_ppn_rate,
        'pph23_rate' => $c->default_pph23_rate,
    ])->values();
@endphp

@extends('layouts.app')

@section('title', ($isEdit ? 'Edit Invoice '.$invoice->invoice_number : 'Buat Invoice Baru').' — DPS Cargo')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">{{ $isEdit ? 'Edit Invoice' : 'Buat Invoice Baru' }}</h1>
            <p class="mt-1 text-sm text-slate-600">Isi detail tagihan &amp; baris orderan. TTD, stempel, total, PPN/PPh 23, dan terbilang dihitung otomatis.</p>
        </div>
        <a href="{{ route('invoices.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
            &larr; Kembali ke Daftar Invoice
        </a>
    </div>

    <form method="POST" action="{{ $formAction }}" id="invoice-form" class="space-y-6">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        {{-- 1. Header & Pelanggan --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-7">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-bold tracking-wider text-slate-700 uppercase">Ditagihkan Kepada (Pelanggan)</h2>
                    <div class="flex items-center gap-2">
                        <select id="customer-preset" class="rounded-lg border border-slate-300 bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-800 focus:border-slate-900 focus:outline-none">
                            <option value="">-- Pilih Pelanggan Tersimpan --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" @selected((string) $val('customer_id') === (string) $customer->id)>
                                    {{ $customer->code }} — {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <input type="hidden" name="customer_id" id="customer_id" value="{{ $val('customer_id') }}">

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700">Nama Pelanggan *</label>
                        <input
                            type="text"
                            name="customer_name"
                            id="customer_name"
                            value="{{ $val('customer_name') }}"
                            placeholder="PT PANCARAN ENERGI TRANSPORTASI"
                            required
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                        >
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Kode Customer</label>
                        <input
                            type="text"
                            name="customer_code"
                            id="customer_code"
                            value="{{ $val('customer_code') }}"
                            placeholder="CUST-007"
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="mt-3.5">
                    <label class="block text-xs font-semibold text-slate-700">Alamat Pelanggan *</label>
                    <textarea
                        name="customer_address"
                        id="customer_address"
                        rows="3"
                        required
                        placeholder="Jl. Tanah Merdeka No.20A, Kali Baru, Kec. Cilincing, Jkt Utara..."
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                    >{{ $val('customer_address') }}</textarea>
                </div>

                <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                        <input type="checkbox" name="save_customer" value="1" class="rounded border-slate-300 text-emerald-600" @checked(old('save_customer'))>
                        <span>Simpan/perbarui data pelanggan ini untuk pemakaian berikutnya (wajib isi Kode Customer)</span>
                    </label>
                    <button
                        type="button"
                        id="apply-customer-to-rows"
                        class="cursor-pointer text-xs font-semibold text-emerald-700 hover:text-emerald-800"
                    >
                        Salin nama ke kolom CUST tabel &darr;
                    </button>
                </div>
            </div>

            {{-- Metadata Invoice --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-5">
                <h2 class="mb-4 text-sm font-bold tracking-wider text-slate-700 uppercase">Informasi Invoice</h2>

                <div class="space-y-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Nomor Invoice *</label>
                        <input
                            type="text"
                            name="invoice_number"
                            value="{{ $val('invoice_number') }}"
                            required
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm focus:border-slate-900 focus:outline-none"
                        >
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Tanggal Invoice *</label>
                            <input
                                type="date"
                                name="invoice_date"
                                id="invoice_date"
                                value="{{ $val('invoice_date') }}"
                                required
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                            >
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Termin (TOP / Hari) *</label>
                            <input
                                type="number"
                                name="termin_days"
                                id="termin_days"
                                value="{{ $val('termin_days', 14) }}"
                                min="0"
                                max="365"
                                required
                                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-slate-900 focus:outline-none"
                            >
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700">Status Pembayaran *</label>
                            <select
                                name="status"
                                class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium focus:border-slate-900 focus:outline-none"
                            >
                                @foreach($statuses as $statusOption)
                                    <option value="{{ $statusOption->value }}" @selected($val('status') === $statusOption->value)>
                                        {{ $statusOption->label() }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2">
                            <div class="text-[11px] font-semibold tracking-wider text-amber-700 uppercase">Jatuh Tempo</div>
                            <div id="preview-due-date" class="mt-0.5 text-sm font-bold text-amber-800">-</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Tabel Orderan --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-slate-900 px-5 py-3.5 text-white">
                <div>
                    <h2 class="text-sm font-bold tracking-wider uppercase">Rincian Orderan</h2>
                    <p class="text-xs text-slate-300">Kolom "Umur (hr)" boleh dikosongkan agar otomatis dihitung dari selisih Tanggal Order &amp; Tanggal Invoice.</p>
                </div>
                <button
                    type="button"
                    id="add-item-btn"
                    class="cursor-pointer rounded-lg bg-emerald-500 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-600"
                >
                    + Tambah Baris Order
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-xs" id="items-table">
                    <thead class="bg-slate-100 text-left font-bold text-slate-700 uppercase">
                        <tr>
                            <th class="px-2.5 py-2.5">Tgl Order *</th>
                            <th class="px-2.5 py-2.5">No. Orderan *</th>
                            <th class="px-2.5 py-2.5">Cust *</th>
                            <th class="px-2.5 py-2.5">No. Resi Cust</th>
                            <th class="px-2.5 py-2.5">Origin *</th>
                            <th class="px-2.5 py-2.5">Tujuan *</th>
                            <th class="w-16 px-2.5 py-2.5 text-right">CL *</th>
                            <th class="w-20 px-2.5 py-2.5 text-right">KG *</th>
                            <th class="w-32 px-2.5 py-2.5 text-right">Nilai (Rp) *</th>
                            <th class="w-24 px-2.5 py-2.5 text-right">Umur (hr)</th>
                            <th class="w-10 px-2 py-2.5 text-center"></th>
                        </tr>
                    </thead>
                    <tbody id="items-tbody" class="divide-y divide-slate-200 bg-white">
                        @foreach($itemsList as $index => $item)
                            <tr class="item-row align-top">
                                <td class="px-2 py-2">
                                    <input type="date" name="items[{{ $index }}][order_date]" value="{{ $item['order_date'] ?? '' }}" required class="item-order-date w-32 rounded border border-slate-300 px-2 py-1.5 text-xs">
                                </td>
                                <td class="px-2 py-2">
                                    <input type="text" name="items[{{ $index }}][order_number]" value="{{ $item['order_number'] ?? '' }}" placeholder="ORD-DPS-..." required class="w-36 rounded border border-slate-300 px-2 py-1.5 text-xs font-medium">
                                </td>
                                <td class="px-2 py-2">
                                    <input type="text" name="items[{{ $index }}][customer_label]" value="{{ $item['customer_label'] ?? '' }}" placeholder="PT ..." required class="item-customer-label w-36 rounded border border-slate-300 px-2 py-1.5 text-xs">
                                </td>
                                <td class="px-2 py-2">
                                    <input type="text" name="items[{{ $index }}][customer_receipt_number]" value="{{ $item['customer_receipt_number'] ?? '' }}" placeholder="DB... / Resi" class="w-40 rounded border border-slate-300 px-2 py-1.5 text-xs">
                                </td>
                                <td class="px-2 py-2">
                                    <input type="text" name="items[{{ $index }}][origin]" value="{{ $item['origin'] ?? '' }}" placeholder="Jakarta" required class="w-24 rounded border border-slate-300 px-2 py-1.5 text-xs">
                                </td>
                                <td class="px-2 py-2">
                                    <input type="text" name="items[{{ $index }}][destination]" value="{{ $item['destination'] ?? '' }}" placeholder="Manado" required class="w-24 rounded border border-slate-300 px-2 py-1.5 text-xs">
                                </td>
                                <td class="px-2 py-2">
                                    <input type="number" name="items[{{ $index }}][collie]" value="{{ $item['collie'] ?? 1 }}" min="0" required class="item-collie w-16 rounded border border-slate-300 px-2 py-1.5 text-right text-xs">
                                </td>
                                <td class="px-2 py-2">
                                    <input type="number" step="0.01" name="items[{{ $index }}][weight_kg]" value="{{ $item['weight_kg'] ?? 0 }}" min="0" required class="item-weight w-20 rounded border border-slate-300 px-2 py-1.5 text-right text-xs">
                                </td>
                                <td class="px-2 py-2">
                                    <input type="number" name="items[{{ $index }}][amount]" value="{{ $item['amount'] ?? 0 }}" min="0" required class="item-amount w-32 rounded border border-slate-300 px-2 py-1.5 text-right text-xs font-semibold">
                                </td>
                                <td class="px-2 py-2">
                                    <input type="number" name="items[{{ $index }}][unbilled_age_days]" value="{{ $item['unbilled_age_days'] ?? '' }}" min="0" placeholder="Auto" class="item-age w-20 rounded border border-slate-300 px-2 py-1.5 text-right text-xs">
                                </td>
                                <td class="px-2 py-2 text-center">
                                    <button type="button" class="remove-item-btn cursor-pointer rounded px-2 py-1 text-rose-600 hover:bg-rose-50" title="Hapus baris">&times;</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50 font-bold text-slate-900">
                        <tr>
                            <td colspan="6" class="px-3 py-2.5 text-right tracking-wider text-slate-600 uppercase">Total</td>
                            <td id="foot-total-collie" class="px-2.5 py-2.5 text-right">0</td>
                            <td id="foot-total-weight" class="px-2.5 py-2.5 text-right">0</td>
                            <td id="foot-total-amount" class="px-2.5 py-2.5 text-right">Rp 0</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- 3. TTD + Stempel & Perhitungan Pajak --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- TTD & Stempel Otomatis --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-5">
                <h2 class="text-sm font-bold tracking-wider text-slate-700 uppercase">Tanda Tangan &amp; Stempel Otomatis</h2>
                <p class="mt-1 text-xs text-slate-500">Gambar TTD &amp; Stempel berlatar transparan otomatis ditempel ke PDF.</p>

                <div class="mt-4 flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4">
                    <div id="sig-preview-date" class="text-xs text-slate-600">-</div>
                    <div id="sig-preview-company" class="text-xs font-bold text-slate-900">{{ $val('company_name') }}</div>
                    <div class="relative my-1 h-24 w-56">
                        <img
                            id="preview-stamp-img"
                            src="{{ $assets['stamp'] }}"
                            alt="Stempel DPS Cargo"
                            class="pointer-events-none absolute top-5 left-2 w-32 opacity-90 transition-opacity"
                        >
                        <img
                            id="preview-signature-img"
                            src="{{ $assets['signature'] }}"
                            alt="Tanda Tangan Itha"
                            class="pointer-events-none absolute top-0 left-20 w-20 transition-opacity"
                        >
                    </div>
                    <div id="sig-preview-name" class="w-48 border-t border-slate-700 pt-1 text-center text-xs font-bold text-slate-900">
                        {{ $val('signer_name') }}
                    </div>
                </div>

                <div class="mt-4 space-y-2.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Nama Penandatangan *</label>
                        <input
                            type="text"
                            name="signer_name"
                            id="signer_name"
                            value="{{ $val('signer_name') }}"
                            required
                            class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
                        >
                    </div>
                    <div class="flex flex-wrap gap-4 pt-1">
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                            <input type="checkbox" name="include_signature" id="include_signature" value="1" class="rounded border-slate-300 text-emerald-600" @checked($includeSignatureChecked)>
                            <span>Tampilkan TTD Otomatis</span>
                        </label>
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                            <input type="checkbox" name="include_stamp" id="include_stamp" value="1" class="rounded border-slate-300 text-emerald-600" @checked($includeStampChecked)>
                            <span>Tampilkan Stempel Otomatis</span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Pajak & Ringkasan --}}
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs lg:col-span-7">
                <h2 class="mb-4 text-sm font-bold tracking-wider text-slate-700 uppercase">Perhitungan Tagihan &amp; Terbilang</h2>

                <div class="overflow-hidden rounded-xl border border-slate-200">
                    <div class="divide-y divide-slate-200 px-4 text-sm">
                        <div class="flex items-center justify-between py-3">
                            <span class="text-slate-600">Subtotal (DPP)</span>
                            <span id="sum-subtotal" class="font-semibold text-slate-900">Rp 0</span>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 py-3">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="use_ppn" id="use_ppn" value="1" class="rounded border-slate-300 text-emerald-600" @checked($usePpnChecked)>
                                <label for="use_ppn" class="text-slate-700">PPN (%)</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    name="ppn_rate"
                                    id="ppn_rate"
                                    value="{{ $val('ppn_rate', 1.1) }}"
                                    min="0"
                                    max="100"
                                    class="w-20 rounded border border-slate-300 px-2 py-1 text-right text-xs"
                                >
                            </div>
                            <span id="sum-ppn" class="font-medium text-slate-900">Rp 0</span>
                        </div>

                        <div class="flex items-center justify-between py-3 font-bold text-slate-900">
                            <span>TOTAL TAGIHAN</span>
                            <span id="sum-total-tagihan">Rp 0</span>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 py-3">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="use_pph23" id="use_pph23" value="1" class="rounded border-slate-300 text-emerald-600" @checked($usePph23Checked)>
                                <label for="use_pph23" class="text-slate-700">(&ndash;) PPh 23 (%) dipotong pelanggan</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    name="pph23_rate"
                                    id="pph23_rate"
                                    value="{{ $val('pph23_rate', 2.0) }}"
                                    min="0"
                                    max="100"
                                    class="w-20 rounded border border-slate-300 px-2 py-1 text-right text-xs"
                                >
                            </div>
                            <span id="sum-pph23" class="font-medium text-slate-700">&ndash;Rp 0</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between bg-slate-900 px-4 py-3.5 text-white">
                        <span class="text-xs font-bold tracking-wider uppercase">Jumlah Yang Harus Dibayar</span>
                        <span id="sum-grand-total" class="text-xl font-bold">Rp 0</span>
                    </div>
                </div>

                <div class="mt-4 rounded-lg border-l-4 border-emerald-500 bg-emerald-50 px-4 py-3 text-sm text-slate-700 italic">
                    <span class="font-semibold not-italic text-emerald-800">Terbilang:</span>
                    <span id="preview-terbilang">Nol rupiah</span>
                </div>

                <div class="mt-3">
                    <label class="block text-xs font-semibold text-slate-600">Override Terbilang (Opsional — kosongkan untuk otomatis)</label>
                    <input
                        type="text"
                        name="terbilang_override"
                        value="{{ old('terbilang_override') }}"
                        placeholder="Biarkan kosong untuk terbilang otomatis"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-1.5 text-xs text-slate-700"
                    >
                </div>
            </div>
        </div>

        {{-- 4. Pengaturan Perusahaan & Rekening (Collapsible) --}}
        <details class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <summary class="cursor-pointer text-sm font-bold tracking-wider text-slate-700 uppercase">
                Pengaturan Perusahaan, Rekening Pembayaran &amp; Footer (Sudah Terisi Default)
            </summary>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Nama Perusahaan *</label>
                    <input type="text" name="company_name" id="company_name" value="{{ $val('company_name') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Tagline Perusahaan *</label>
                    <input type="text" name="company_tagline" value="{{ $val('company_tagline') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700">Alamat Perusahaan *</label>
                    <input type="text" name="company_address" value="{{ $val('company_address') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Nama Bank *</label>
                    <input type="text" name="bank_name" value="{{ $val('bank_name') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Nomor Rekening *</label>
                    <input type="text" name="bank_account" value="{{ $val('bank_account') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Atas Nama Rekening *</label>
                    <input type="text" name="bank_account_name" value="{{ $val('bank_account_name') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Teks Footer</label>
                    <input type="text" name="footer_text" value="{{ $val('footer_text') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700">Catatan Pembayaran</label>
                    <textarea name="payment_note" rows="2" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $val('payment_note') }}</textarea>
                </div>
            </div>
        </details>

        {{-- Action Bar --}}
        <div class="flex flex-col-reverse justify-end gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xs sm:flex-row sm:items-center">
            <a href="{{ route('invoices.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">
                Batal
            </a>
            <button
                type="submit"
                name="submit_action"
                value="save"
                class="cursor-pointer rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-slate-800"
            >
                Simpan &amp; Lihat Preview
            </button>
            <button
                type="submit"
                name="submit_action"
                value="download"
                class="cursor-pointer rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700"
            >
                Simpan &amp; Download PDF
            </button>
        </div>
    </form>

    <template id="item-row-template">
        <tr class="item-row align-top">
            <td class="px-2 py-2">
                <input type="date" name="items[__INDEX__][order_date]" value="{{ now()->toDateString() }}" required class="item-order-date w-32 rounded border border-slate-300 px-2 py-1.5 text-xs">
            </td>
            <td class="px-2 py-2">
                <input type="text" name="items[__INDEX__][order_number]" placeholder="ORD-DPS-..." required class="w-36 rounded border border-slate-300 px-2 py-1.5 text-xs font-medium">
            </td>
            <td class="px-2 py-2">
                <input type="text" name="items[__INDEX__][customer_label]" placeholder="PT ..." required class="item-customer-label w-36 rounded border border-slate-300 px-2 py-1.5 text-xs">
            </td>
            <td class="px-2 py-2">
                <input type="text" name="items[__INDEX__][customer_receipt_number]" placeholder="DB... / Resi" class="w-40 rounded border border-slate-300 px-2 py-1.5 text-xs">
            </td>
            <td class="px-2 py-2">
                <input type="text" name="items[__INDEX__][origin]" value="Jakarta" required class="w-24 rounded border border-slate-300 px-2 py-1.5 text-xs">
            </td>
            <td class="px-2 py-2">
                <input type="text" name="items[__INDEX__][destination]" value="Manado" required class="w-24 rounded border border-slate-300 px-2 py-1.5 text-xs">
            </td>
            <td class="px-2 py-2">
                <input type="number" name="items[__INDEX__][collie]" value="1" min="0" required class="item-collie w-16 rounded border border-slate-300 px-2 py-1.5 text-right text-xs">
            </td>
            <td class="px-2 py-2">
                <input type="number" step="0.01" name="items[__INDEX__][weight_kg]" value="0" min="0" required class="item-weight w-20 rounded border border-slate-300 px-2 py-1.5 text-right text-xs">
            </td>
            <td class="px-2 py-2">
                <input type="number" name="items[__INDEX__][amount]" value="0" min="0" required class="item-amount w-32 rounded border border-slate-300 px-2 py-1.5 text-right text-xs font-semibold">
            </td>
            <td class="px-2 py-2">
                <input type="number" name="items[__INDEX__][unbilled_age_days]" min="0" placeholder="Auto" class="item-age w-20 rounded border border-slate-300 px-2 py-1.5 text-right text-xs">
            </td>
            <td class="px-2 py-2 text-center">
                <button type="button" class="remove-item-btn cursor-pointer rounded px-2 py-1 text-rose-600 hover:bg-rose-50" title="Hapus baris">&times;</button>
            </td>
        </tr>
    </template>

    <script>
        (() => {
            const customers = @json($customersJson);
            const monthsLong = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            const terbilangWords = [
                '', 'satu', 'dua', 'tiga', 'empat', 'lima',
                'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'
            ];

            function convertTerbilang(n) {
                n = Math.floor(Math.abs(n));
                if (n < 12) return terbilangWords[n];
                if (n < 20) return convertTerbilang(n - 10) + ' belas';
                if (n < 100) return (convertTerbilang(Math.floor(n / 10)) + ' puluh ' + convertTerbilang(n % 10)).trim();
                if (n < 200) return ('seratus ' + convertTerbilang(n - 100)).trim();
                if (n < 1000) return (convertTerbilang(Math.floor(n / 100)) + ' ratus ' + convertTerbilang(n % 100)).trim();
                if (n < 2000) return ('seribu ' + convertTerbilang(n - 1000)).trim();
                if (n < 1000000) return (convertTerbilang(Math.floor(n / 1000)) + ' ribu ' + convertTerbilang(n % 1000)).trim();
                if (n < 1000000000) return (convertTerbilang(Math.floor(n / 1000000)) + ' juta ' + convertTerbilang(n % 1000000)).trim();
                if (n < 1000000000000) return (convertTerbilang(Math.floor(n / 1000000000)) + ' miliar ' + convertTerbilang(n % 1000000000)).trim();
                return (convertTerbilang(Math.floor(n / 1000000000000)) + ' triliun ' + convertTerbilang(n % 1000000000000)).trim();
            }

            function formatTerbilangRupiah(amount) {
                const v = Math.round(Math.abs(amount));
                if (v === 0) return 'Nol rupiah';
                const txt = convertTerbilang(v).replace(/\s+/g, ' ').trim();
                return txt.charAt(0).toUpperCase() + txt.slice(1) + ' rupiah';
            }

            function formatNumberId(num) {
                const isWhole = Math.abs(num - Math.round(num)) < 0.005;
                return new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: isWhole ? 0 : 2,
                    maximumFractionDigits: isWhole ? 0 : 2,
                }).format(isWhole ? Math.round(num) : num);
            }

            function formatDateLongId(dateStr) {
                if (!dateStr) return '-';
                const parts = dateStr.split('-').map(Number);
                if (parts.length !== 3) return '-';
                const dt = new Date(parts[0], parts[1] - 1, parts[2]);
                return `${dt.getDate()} ${monthsLong[dt.getMonth()]} ${dt.getFullYear()}`;
            }

            const tbody = document.getElementById('items-tbody');
            const template = document.getElementById('item-row-template');
            const invoiceDateEl = document.getElementById('invoice_date');
            const terminDaysEl = document.getElementById('termin_days');
            const usePpnEl = document.getElementById('use_ppn');
            const ppnRateEl = document.getElementById('ppn_rate');
            const usePph23El = document.getElementById('use_pph23');
            const pph23RateEl = document.getElementById('pph23_rate');

            function reindexRows() {
                tbody.querySelectorAll('.item-row').forEach((row, idx) => {
                    row.querySelectorAll('input').forEach((input) => {
                        input.name = input.name.replace(/items\[\d+\]/, `items[${idx}]`);
                    });
                });
            }

            function recalculate() {
                let totalCl = 0;
                let totalKg = 0;
                let subtotal = 0;

                const invDateStr = invoiceDateEl.value;
                const invDate = invDateStr ? new Date(invDateStr + 'T00:00:00') : null;

                tbody.querySelectorAll('.item-row').forEach((row) => {
                    totalCl += parseInt(row.querySelector('.item-collie').value || '0', 10);
                    totalKg += parseFloat(row.querySelector('.item-weight').value || '0');
                    subtotal += parseInt(row.querySelector('.item-amount').value || '0', 10);

                    const orderDateVal = row.querySelector('.item-order-date').value;
                    const ageInput = row.querySelector('.item-age');
                    if (invDate && orderDateVal) {
                        const orderDate = new Date(orderDateVal + 'T00:00:00');
                        const diffDays = Math.max(0, Math.round((invDate - orderDate) / 86400000));
                        ageInput.placeholder = `${diffDays} hr`;
                    }
                });

                const ppnRate = parseFloat(ppnRateEl.value || '0');
                const pph23Rate = parseFloat(pph23RateEl.value || '0');

                const ppnAmount = usePpnEl.checked ? Math.round(subtotal * (ppnRate / 100)) : 0;
                const totalTagihan = subtotal + ppnAmount;
                const pph23Amount = usePph23El.checked ? Math.round(subtotal * (pph23Rate / 100)) : 0;
                const grandTotal = Math.max(0, totalTagihan - pph23Amount);

                document.getElementById('foot-total-collie').textContent = formatNumberId(totalCl);
                document.getElementById('foot-total-weight').textContent = formatNumberId(totalKg);
                document.getElementById('foot-total-amount').textContent = 'Rp ' + formatNumberId(subtotal);

                document.getElementById('sum-subtotal').textContent = 'Rp ' + formatNumberId(subtotal);
                document.getElementById('sum-ppn').textContent = 'Rp ' + formatNumberId(ppnAmount);
                document.getElementById('sum-total-tagihan').textContent = 'Rp ' + formatNumberId(totalTagihan);
                document.getElementById('sum-pph23').textContent = '–Rp ' + formatNumberId(pph23Amount);
                document.getElementById('sum-grand-total').textContent = 'Rp ' + formatNumberId(grandTotal);
                document.getElementById('preview-terbilang').textContent = formatTerbilangRupiah(grandTotal);

                if (invDate) {
                    const termin = parseInt(terminDaysEl.value || '0', 10);
                    const dueDate = new Date(invDate.getTime() + termin * 86400000);
                    const dueStr = `${dueDate.getFullYear()}-${String(dueDate.getMonth() + 1).padStart(2, '0')}-${String(dueDate.getDate()).padStart(2, '0')}`;
                    document.getElementById('preview-due-date').textContent = formatDateLongId(dueStr);
                    document.getElementById('sig-preview-date').textContent = formatDateLongId(invDateStr);
                }
            }

            function syncSignaturePreview() {
                document.getElementById('preview-signature-img').style.opacity = document.getElementById('include_signature').checked ? '1' : '0.08';
                document.getElementById('preview-stamp-img').style.opacity = document.getElementById('include_stamp').checked ? '0.9' : '0.08';
                document.getElementById('sig-preview-name').textContent = document.getElementById('signer_name').value || '-';
                document.getElementById('sig-preview-company').textContent = document.getElementById('company_name').value || '-';
            }

            document.getElementById('add-item-btn').addEventListener('click', () => {
                const idx = tbody.querySelectorAll('.item-row').length;
                const html = template.innerHTML.replaceAll('__INDEX__', String(idx));
                tbody.insertAdjacentHTML('beforeend', html);
                const lastRow = tbody.querySelector('.item-row:last-child');
                const customerName = document.getElementById('customer_name').value;
                if (customerName && lastRow) {
                    lastRow.querySelector('.item-customer-label').value = customerName;
                }
                recalculate();
            });

            tbody.addEventListener('click', (event) => {
                if (event.target.classList.contains('remove-item-btn')) {
                    const rows = tbody.querySelectorAll('.item-row');
                    if (rows.length <= 1) {
                        alert('Minimal harus ada 1 baris order.');
                        return;
                    }
                    event.target.closest('.item-row').remove();
                    reindexRows();
                    recalculate();
                }
            });

            document.getElementById('customer-preset').addEventListener('change', (event) => {
                const id = Number(event.target.value);
                const found = customers.find((c) => c.id === id);
                if (!found) return;

                document.getElementById('customer_id').value = found.id;
                document.getElementById('customer_name').value = found.name;
                document.getElementById('customer_code').value = found.code;
                document.getElementById('customer_address').value = found.address;
                terminDaysEl.value = found.termin_days;
                ppnRateEl.value = found.ppn_rate;
                pph23RateEl.value = found.pph23_rate;

                tbody.querySelectorAll('.item-customer-label').forEach((input) => {
                    if (!input.value.trim()) {
                        input.value = found.short_name;
                    }
                });

                recalculate();
            });

            document.getElementById('apply-customer-to-rows').addEventListener('click', () => {
                const name = document.getElementById('customer_name').value.trim();
                if (!name) return;
                tbody.querySelectorAll('.item-customer-label').forEach((input) => {
                    input.value = name;
                });
            });

            document.getElementById('invoice-form').addEventListener('input', () => {
                recalculate();
                syncSignaturePreview();
            });

            document.getElementById('invoice-form').addEventListener('change', () => {
                recalculate();
                syncSignaturePreview();
            });

            recalculate();
            syncSignaturePreview();
        })();
    </script>
@endsection
