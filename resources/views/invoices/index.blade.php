@php
    use App\Enums\InvoiceStatus;
    use App\Services\InvoiceFormattingService;
@endphp
@extends('layouts.app')

@section('title', 'Daftar Invoice — DPS Cargo')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Invoice</h1>
            <p class="mt-1 text-sm text-slate-600">Isi data order, tanda tangan &amp; stempel otomatis terpasang, lalu download PDF siap kirim.</p>
        </div>
        <a
            href="{{ route('invoices.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700"
        >
            <span>+ Buat Invoice Baru</span>
        </a>
    </div>

    {{-- Stats --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="text-xs font-semibold tracking-wider text-slate-500 uppercase">Total Invoice</div>
            <div class="mt-1 text-2xl font-bold text-slate-900">{{ $stats['total_count'] }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $stats['unpaid_count'] }} belum lunas</div>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-4 shadow-xs">
            <div class="text-xs font-semibold tracking-wider text-amber-700 uppercase">Total Belum Lunas</div>
            <div class="mt-1 text-2xl font-bold text-amber-800">{{ InvoiceFormattingService::rupiah($stats['unpaid_total']) }}</div>
            <div class="mt-1 text-xs text-amber-700">Nilai bersih siap tagih</div>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4 shadow-xs">
            <div class="text-xs font-semibold tracking-wider text-emerald-700 uppercase">Total Sudah Lunas</div>
            <div class="mt-1 text-2xl font-bold text-emerald-800">{{ InvoiceFormattingService::rupiah($stats['paid_total']) }}</div>
            <div class="mt-1 text-xs text-emerald-700">Pembayaran diterima</div>
        </div>
    </div>

    {{-- Filters --}}
    <form method="GET" action="{{ route('invoices.index') }}" class="mb-5 flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xs sm:flex-row sm:items-center">
        <div class="flex-1">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nomor invoice, nama pelanggan, atau kode customer..."
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-900 focus:border-slate-900 focus:outline-none"
            >
        </div>
        <div class="flex items-center gap-2">
            <select
                name="status"
                class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-900 focus:outline-none"
            >
                <option value="all" @selected($statusFilter === 'all')>Semua Status</option>
                <option value="{{ InvoiceStatus::BelumLunas->value }}" @selected($statusFilter === InvoiceStatus::BelumLunas->value)>Belum Lunas</option>
                <option value="{{ InvoiceStatus::Lunas->value }}" @selected($statusFilter === InvoiceStatus::Lunas->value)>Lunas</option>
            </select>
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800">
                Filter
            </button>
            @if($search !== '' || $statusFilter !== 'all')
                <a href="{{ route('invoices.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Invoice List --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        @if($invoices->isEmpty())
            <div class="px-6 py-12 text-center">
                <div class="text-base font-semibold text-slate-800">Belum ada invoice</div>
                <p class="mt-1 text-sm text-slate-500">Klik tombol "Buat Invoice Baru" untuk membuat invoice PDF pertama Anda.</p>
                <a
                    href="{{ route('invoices.create') }}"
                    class="mt-4 inline-flex items-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700"
                >
                    + Buat Invoice Baru
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-900 text-left text-xs font-semibold tracking-wider text-white uppercase">
                        <tr>
                            <th class="px-4 py-3">Invoice</th>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3">Tanggal &amp; Jatuh Tempo</th>
                            <th class="px-4 py-3 text-right">Harus Dibayar</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @foreach($invoices as $invoice)
                            <tr class="hover:bg-slate-50/80">
                                <td class="px-4 py-3.5">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="font-semibold text-slate-900 hover:text-emerald-700">
                                        {{ $invoice->invoice_number }}
                                    </a>
                                    <div class="mt-0.5 text-xs text-slate-500">
                                        {{ $invoice->items_count }} order
                                        @if($invoice->include_signature || $invoice->include_stamp)
                                            &bull; TTD &amp; Stempel aktif
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-slate-900">{{ $invoice->customer_name }}</div>
                                    @if(filled($invoice->customer_code))
                                        <div class="text-xs text-slate-500">{{ $invoice->customer_code }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">
                                    <div>Tgl: <span class="font-medium text-slate-900">{{ $invoice->formatted_invoice_date }}</span></div>
                                    <div class="mt-0.5 text-amber-700">Tempo: {{ $invoice->formatted_due_date }} ({{ $invoice->termin_days }} hari)</div>
                                </td>
                                <td class="px-4 py-3.5 text-right font-bold whitespace-nowrap text-slate-900">
                                    {{ InvoiceFormattingService::rupiah($invoice->grand_total) }}
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <form method="POST" action="{{ route('invoices.toggle-status', $invoice) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            title="Klik untuk ubah status"
                                            class="inline-flex cursor-pointer items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold transition {{ $invoice->status->isPaid() ? 'border-emerald-300 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'border-amber-300 bg-amber-50 text-amber-700 hover:bg-amber-100' }}"
                                        >
                                            {{ $invoice->status->label() }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex flex-wrap items-center justify-end gap-1.5">
                                        <a
                                            href="{{ route('invoices.pdf', $invoice) }}"
                                            class="rounded-lg bg-emerald-600 px-2.5 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700"
                                        >
                                            Download PDF
                                        </a>
                                        <a
                                            href="{{ route('invoices.show', $invoice) }}"
                                            class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                        >
                                            Preview
                                        </a>
                                        <a
                                            href="{{ route('invoices.edit', $invoice) }}"
                                            class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                        >
                                            Edit
                                        </a>
                                        <a
                                            href="{{ route('invoices.create', ['duplicate' => $invoice->id]) }}"
                                            class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                        >
                                            Duplikat
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('invoices.destroy', $invoice) }}"
                                            onsubmit="return confirm('Hapus invoice {{ $invoice->invoice_number }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="cursor-pointer rounded-lg border border-rose-200 bg-white px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($invoices->hasPages())
                <div class="border-t border-slate-200 px-4 py-3">
                    {{ $invoices->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
