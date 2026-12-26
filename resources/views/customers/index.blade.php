@extends('layouts.app')

@section('title', 'Daftar Pelanggan — DPS Cargo')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Data Pelanggan</h1>
        <p class="mt-1 text-sm text-slate-600">Simpan data pelanggan tetap agar pengisian invoice berikutnya cukup 1 klik.</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Add Customer Form --}}
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <h2 class="text-base font-bold text-slate-900">Tambah Pelanggan Baru</h2>
            <form method="POST" action="{{ route('customers.store') }}" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Kode Customer *</label>
                    <input type="text" name="code" value="{{ old('code') }}" placeholder="CUST-008" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Nama Perusahaan / Pelanggan *</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="PT CONTOH LOGISTIK" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Nama Singkat di Tabel (Opsional)</label>
                    <input type="text" name="short_name" value="{{ old('short_name') }}" placeholder="Sama dengan nama di atas" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700">Alamat Lengkap *</label>
                    <textarea name="address" rows="3" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('address') }}</textarea>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">Termin (hr)</label>
                        <input type="number" name="default_termin_days" value="{{ old('default_termin_days', 14) }}" min="0" required class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">PPN (%)</label>
                        <input type="number" step="0.01" name="default_ppn_rate" value="{{ old('default_ppn_rate', 1.1) }}" min="0" required class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700">PPh 23 (%)</label>
                        <input type="number" step="0.01" name="default_pph23_rate" value="{{ old('default_pph23_rate', 2.0) }}" min="0" required class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="w-full cursor-pointer rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                    Simpan Pelanggan
                </button>
            </form>
        </div>

        {{-- Customer List --}}
        <div class="lg:col-span-2">
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="border-b border-slate-200 bg-slate-900 px-4 py-3 text-xs font-semibold tracking-wider text-white uppercase">
                    Pelanggan Tersimpan ({{ $customers->count() }})
                </div>
                @if($customers->isEmpty())
                    <div class="p-8 text-center text-sm text-slate-500">Belum ada data pelanggan tersimpan.</div>
                @else
                    <div class="divide-y divide-slate-200">
                        @foreach($customers as $customer)
                            <div class="p-4">
                                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="rounded bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-700">{{ $customer->code }}</span>
                                            <span class="font-bold text-slate-900">{{ $customer->name }}</span>
                                        </div>
                                        <p class="mt-1 text-xs text-slate-600">{{ $customer->address }}</p>
                                        <div class="mt-1.5 text-xs text-slate-500">
                                            Termin {{ $customer->default_termin_days }} hari &bull;
                                            PPN {{ $customer->default_ppn_rate }}% &bull;
                                            PPh 23 {{ $customer->default_pph23_rate }}% &bull;
                                            {{ $customer->invoices_count }} invoice
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 items-center gap-2">
                                        <form
                                            method="POST"
                                            action="{{ route('customers.destroy', $customer) }}"
                                            onsubmit="return confirm('Hapus pelanggan {{ $customer->name }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cursor-pointer rounded-lg border border-rose-200 px-2.5 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
