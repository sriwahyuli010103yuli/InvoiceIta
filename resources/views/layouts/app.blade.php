<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Invoice Otomatis — DPS Cargo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-900 antialiased">
    <header class="border-b border-slate-800 bg-slate-900 text-white shadow-sm">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/dps-logo.png') }}" alt="DPS Cargo" class="h-10 w-10 rounded-lg object-cover ring-1 ring-white/15">
                <div>
                    <div class="text-sm font-bold tracking-wide text-white">PT. TADULAKO AWAL KREASI</div>
                    <div class="text-xs text-sky-300">Sistem Invoice Otomatis — DPS Cargo</div>
                </div>
            </a>

            <nav class="flex flex-wrap items-center gap-2 sm:gap-3">
                <a
                    href="{{ route('home') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-800/70 hover:text-white"
                >
                    Profil PT
                </a>
                <a
                    href="{{ route('invoices.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('invoices.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}"
                >
                    Daftar Invoice
                </a>
                <a
                    href="{{ route('customers.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs('customers.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}"
                >
                    Pelanggan
                </a>
                <a
                    href="{{ route('invoices.create') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-500 px-3.5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-600"
                >
                    <span>+</span>
                    <span>Buat Invoice</span>
                </a>

                @auth
                    <div class="ml-1 flex items-center gap-2 border-l border-slate-700 pl-3">
                        <span class="hidden text-xs text-slate-300 md:inline">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="cursor-pointer rounded-lg border border-slate-700 bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-200 transition hover:border-rose-500/60 hover:bg-rose-950/60 hover:text-rose-200"
                            >
                                Keluar
                            </button>
                        </form>
                    </div>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-5 flex items-center justify-between gap-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <div class="font-semibold">Mohon periksa kembali data berikut:</div>
                <ul class="mt-1 list-inside list-disc space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
