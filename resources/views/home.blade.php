<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PT. TADULAKO AWAL KREASI — DPS Cargo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    {{-- Top Navigation --}}
    <header class="sticky top-0 z-30 border-b border-slate-800 bg-slate-900/95 text-white backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/dps-logo.png') }}" alt="DPS Cargo" class="h-10 w-10 rounded-lg object-cover ring-1 ring-white/15">
                <div>
                    <div class="text-sm font-bold tracking-wide text-white">PT. TADULAKO AWAL KREASI</div>
                    <div class="text-xs text-sky-300">DPS Cargo &bull; Logistik cerdas, bisnis lancar</div>
                </div>
            </a>

            <nav class="flex flex-wrap items-center gap-2 sm:gap-4">
                <a href="#tentang" class="hidden text-sm font-medium text-slate-300 transition hover:text-white md:inline">Profil Perusahaan</a>
                <a href="#layanan" class="hidden text-sm font-medium text-slate-300 transition hover:text-white md:inline">Layanan</a>
                <a href="#info-kantor" class="hidden text-sm font-medium text-slate-300 transition hover:text-white md:inline">Kantor &amp; Pembayaran</a>

                @auth
                    <a
                        href="{{ route('invoices.index') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-600"
                    >
                        <span>Dashboard Invoice</span>
                        <span>&rarr;</span>
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-emerald-500 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-600"
                    >
                        <span>Masuk Admin</span>
                        <span>&rarr;</span>
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    @if(session('success'))
        <div class="mx-auto mt-4 max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-slate-900 text-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-20">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/30 bg-sky-500/10 px-3 py-1 text-xs font-semibold tracking-wider text-sky-300 uppercase">
                    Profil Resmi Perusahaan &bull; DPS Cargo
                </div>
                <h1 class="mt-4 text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl">
                    PT. TADULAKO AWAL KREASI
                </h1>
                <p class="mt-2 text-lg font-medium text-sky-300">
                    Logistik cerdas, bisnis lancar.
                </p>
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-slate-300 sm:text-base">
                    Perusahaan jasa pengangkutan kargo dan logistik yang melayani pengiriman barang antar kota dan antar pulau dengan pencatatan resi, berat, serta administrasi penagihan yang akurat, transparan, dan terstandar.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @auth
                        <a
                            href="{{ route('invoices.index') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-600"
                        >
                            <span>Buka Portal Invoice Admin</span>
                            <span>&rarr;</span>
                        </a>
                        <a
                            href="{{ route('invoices.create') }}"
                            class="inline-flex items-center gap-2 rounded-xl border border-slate-600 bg-slate-800/80 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800"
                        >
                            + Buat Invoice Baru
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-600"
                        >
                            <span>Masuk Akun Admin untuk Isi Invoice</span>
                            <span>&rarr;</span>
                        </a>
                        <a
                            href="#info-kantor"
                            class="inline-flex items-center gap-2 rounded-xl border border-slate-600 bg-slate-800/80 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:bg-slate-800"
                        >
                            Info Kantor &amp; Pembayaran
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Company Identity Card --}}
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-2xl border border-slate-700/80 bg-slate-800/70 shadow-xl">
                    <div class="p-6">
                        <div class="flex items-center gap-4">
                            <img src="{{ asset('images/dps-logo.png') }}" alt="Logo DPS" class="h-16 w-16 rounded-xl object-cover ring-1 ring-white/15">
                            <div>
                                <div class="text-xs font-semibold tracking-wider text-amber-300 uppercase">Identitas Resmi</div>
                                <div class="text-lg font-bold text-white">DPS CARGO</div>
                                <div class="text-xs text-slate-300">Divisi Keuangan &amp; Penagihan</div>
                            </div>
                        </div>

                        <div class="mt-6 space-y-3 border-t border-slate-700 pt-5 text-xs">
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-400">Badan Usaha</span>
                                <span class="text-right font-semibold text-white">PT. TADULAKO AWAL KREASI</span>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-400">Lokasi Kantor</span>
                                <span class="text-right font-medium text-slate-200">Barombong, Sulawesi Selatan</span>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-400">Bank Resmi</span>
                                <span class="text-right font-semibold text-emerald-300">BCA &bull; 7327300006</span>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <span class="text-slate-400">Otorisasi Finance</span>
                                <span class="text-right font-medium text-white">itha ( Finance )</span>
                            </div>
                        </div>

                        <div class="mt-5 flex items-center justify-center rounded-xl bg-white p-3">
                            <img src="{{ asset('images/stempel-dps.png') }}" alt="Stempel DPS Cargo" class="h-14 w-auto object-contain">
                        </div>
                    </div>
                    <img src="{{ asset('images/header-strip.png') }}" alt="" class="h-1.5 w-full object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- Profil & Tentang Perusahaan --}}
    <section id="tentang" class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <div class="text-xs font-bold tracking-wider text-emerald-700 uppercase">Tentang Perusahaan</div>
                    <h2 class="mt-2 text-2xl font-bold text-slate-900">Mitra Pengiriman Kargo Andal untuk Bisnis Anda</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        <strong class="text-slate-900">PT. TADULAKO AWAL KREASI</strong> beroperasi dengan merek layanan <strong class="text-slate-900">DPS Cargo</strong>, berpusat di Sulawesi Selatan dan melayani kebutuhan distribusi logistik perusahaan di berbagai rute pengiriman nasional seperti Jakarta, Manado, Makassar, dan kota tujuan lainnya.
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        Melalui portal ini, tim administrasi dan keuangan dapat menerbitkan invoice penagihan secara otomatis dengan format resmi perusahaan—lengkap dengan perhitungan PPN, PPh 23, jatuh tempo termin (TOP), terbilang rupiah, serta tanda tangan dan stempel perusahaan dalam satu dokumen PDF siap kirim.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-3 lg:col-span-5">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold text-slate-500 uppercase">Standar Pajak</div>
                        <div class="mt-1 text-lg font-bold text-slate-900">PPN 1,1%</div>
                        <div class="mt-0.5 text-xs text-slate-600">Otomatis dari subtotal DPP</div>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <div class="text-xs font-semibold text-slate-500 uppercase">Potongan PPh</div>
                        <div class="mt-1 text-lg font-bold text-slate-900">PPh 23 (2%)</div>
                        <div class="mt-0.5 text-xs text-slate-600">Disesuaikan per pelanggan</div>
                    </div>
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <div class="text-xs font-semibold text-amber-700 uppercase">Termin (TOP)</div>
                        <div class="mt-1 text-lg font-bold text-amber-800">Fleksibel</div>
                        <div class="mt-0.5 text-xs text-amber-700">Jatuh tempo terhitung otomatis</div>
                    </div>
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                        <div class="text-xs font-semibold text-emerald-700 uppercase">Output Dokumen</div>
                        <div class="mt-1 text-lg font-bold text-emerald-800">PDF Resmi</div>
                        <div class="mt-0.5 text-xs text-emerald-700">TTD &amp; stempel otomatis</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Layanan --}}
    <section id="layanan" class="mx-auto max-w-7xl px-4 pb-12 sm:px-6 lg:px-8">
        <div class="mb-6">
            <div class="text-xs font-bold tracking-wider text-emerald-700 uppercase">Layanan &amp; Operasional</div>
            <h2 class="mt-1 text-2xl font-bold text-slate-900">Fokus Layanan PT. TADULAKO AWAL KREASI</h2>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-sm font-bold text-white">01</div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Pengiriman Kargo Bisnis</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Pengiriman barang korporat dan suku cadang antar daerah dengan pendataan jumlah koli (CL), berat aktual/kubikasi (KG), dan rute asal-tujuan yang jelas.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-sm font-bold text-white">02</div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Dokumentasi Resi &amp; Order</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Setiap pengiriman terhubung dengan nomor orderan dan nomor resi pelanggan serta pemantauan umur tagihan hingga proses penagihan selesai.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-amber-600 text-sm font-bold text-white">03</div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Penagihan Invoice Otomatis</h3>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Pembuatan invoice pelanggan dilakukan terpusat melalui akun admin untuk menghasilkan file PDF siap kirim lengkap dengan tanda tangan dan stempel perusahaan.
                </p>
            </div>
        </div>
    </section>

    {{-- Kantor, Rekening & Portal Admin --}}
    <section id="info-kantor" class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="text-xs font-bold tracking-wider text-slate-500 uppercase">Alamat Kantor</div>
                <div class="mt-2 text-base font-bold text-slate-900">PT. TADULAKO AWAL KREASI</div>
                <p class="mt-2 text-sm leading-relaxed text-slate-600">
                    Jl. Andi Mappainga No. 58N Tamalate, Kec. Barombong, Sulawesi Selatan
                </p>
                <div class="mt-4 border-t border-slate-100 pt-3 text-xs text-slate-500">
                    Penanggung Jawab Finance: <strong class="text-slate-800">itha ( Finance )</strong>
                </div>
            </div>

            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6 shadow-xs">
                <div class="text-xs font-bold tracking-wider text-emerald-700 uppercase">Rekening Pembayaran Resmi</div>
                <div class="mt-2 text-base font-bold text-slate-900">Bank Central Asia (BCA)</div>
                <div class="mt-1 font-mono text-lg font-bold text-slate-900">7327300006</div>
                <div class="mt-1 text-sm text-slate-700">a.n. TADULAKO AWAL KREASI PT</div>
                <p class="mt-4 text-xs leading-relaxed text-emerald-800">
                    Mohon cantumkan nomor invoice pada berita transfer. Bukti potong PPh 23 mohon dikirimkan ke kami.
                </p>
            </div>

            <div class="flex flex-col justify-between rounded-2xl bg-slate-900 p-6 text-white shadow-xs">
                <div>
                    <div class="text-xs font-bold tracking-wider text-sky-300 uppercase">Portal Admin Keuangan</div>
                    <h3 class="mt-2 text-lg font-bold">Buat &amp; Kelola Invoice</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">
                        Masuk menggunakan akun admin untuk mengisi orderan, membuat invoice baru, memperbarui status lunas, dan mengunduh PDF.
                    </p>
                </div>
                <div class="mt-6">
                    @auth
                        <a
                            href="{{ route('invoices.index') }}"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-600"
                        >
                            Masuk ke Dashboard Invoice &rarr;
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-600"
                        >
                            Login Akun Admin &rarr;
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <footer class="border-t border-slate-200 bg-white py-6 text-xs text-slate-500">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 sm:flex-row sm:px-6 lg:px-8">
            <span>&copy; {{ date('Y') }} PT. TADULAKO AWAL KREASI — DPS Cargo.</span>
            <span>Sistem Invoice Otomatis</span>
        </div>
    </footer>
</body>
</html>
