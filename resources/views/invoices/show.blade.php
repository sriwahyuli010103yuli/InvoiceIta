@php
    use App\Services\InvoiceFormattingService;
@endphp
@extends('layouts.app')

@section('title', $invoice->invoice_number.' — Preview Invoice')

@section('content')
    <div class="mb-5 flex flex-col justify-between gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-xs lg:flex-row lg:items-center">
        <div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-lg font-bold text-slate-900">{{ $invoice->invoice_number }}</h1>
                <span class="rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $invoice->status->isPaid() ? 'border-emerald-300 bg-emerald-50 text-emerald-700' : 'border-amber-300 bg-amber-50 text-amber-700' }}">
                    {{ $invoice->status->label() }}
                </span>
            </div>
            <p class="mt-1 text-xs text-slate-500">
                {{ $invoice->customer_name }} &bull; Total Dibayar: <strong class="text-slate-900">{{ InvoiceFormattingService::rupiah($invoice->grand_total) }}</strong>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a
                href="{{ route('invoices.pdf', $invoice) }}"
                class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700"
            >
                Download PDF (Siap Kirim)
            </a>
            <a
                href="{{ route('invoices.pdf', ['invoice' => $invoice, 'inline' => 1]) }}"
                target="_blank"
                rel="noopener"
                class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
            >
                Buka PDF di Tab Baru
            </a>
            <a
                href="{{ route('invoices.edit', $invoice) }}"
                class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
            >
                Edit
            </a>
            <a
                href="{{ route('invoices.create', ['duplicate' => $invoice->id]) }}"
                class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
            >
                Duplikat
            </a>
            <form method="POST" action="{{ route('invoices.toggle-status', $invoice) }}">
                @csrf
                @method('PATCH')
                <button
                    type="submit"
                    class="cursor-pointer rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    {{ $invoice->status->isPaid() ? 'Tandai Belum Lunas' : 'Tandai Lunas' }}
                </button>
            </form>
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-slate-200/70 p-2 shadow-xs sm:p-4">
        <iframe
            src="{{ route('invoices.pdf', ['invoice' => $invoice, 'inline' => 1]) }}"
            title="Preview PDF {{ $invoice->invoice_number }}"
            class="h-[920px] w-full rounded-lg border border-slate-300 bg-white"
        ></iframe>
    </div>

    @if(session('trigger_pdf_download'))
        <iframe src="{{ route('invoices.pdf', $invoice) }}" class="hidden" aria-hidden="true"></iframe>
    @endif
@endsection
