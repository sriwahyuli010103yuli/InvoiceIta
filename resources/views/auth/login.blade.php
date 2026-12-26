<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — PT. TADULAKO AWAL KREASI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col justify-center bg-slate-100 px-4 py-12 text-slate-900 antialiased">
    <div class="mx-auto w-full max-w-md">
        <div class="mb-6 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <img src="{{ asset('images/dps-logo.png') }}" alt="DPS Cargo" class="h-12 w-12 rounded-xl object-cover shadow-sm">
                <div class="text-left">
                    <div class="text-sm font-bold tracking-wide text-slate-900">PT. TADULAKO AWAL KREASI</div>
                    <div class="text-xs font-medium text-slate-500">Portal Admin Invoice &bull; DPS Cargo</div>
                </div>
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="bg-slate-900 px-6 py-5 text-white">
                <h1 class="text-lg font-bold">Masuk Akun Admin</h1>
                <p class="mt-1 text-xs text-slate-300">Silakan login untuk mengisi data invoice dan mengunduh PDF resmi.</p>
            </div>
            <img src="{{ asset('images/header-strip.png') }}" alt="" class="h-1 w-full object-cover">

            <div class="p-6">
                @if($errors->any())
                    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs font-medium text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700">Email Admin</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="admin@tadulako.com"
                            required
                            autofocus
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="Masukkan password admin"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-900 focus:outline-none"
                        >
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                            <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-emerald-600">
                            <span>Ingat sesi login saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full cursor-pointer rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-emerald-700"
                    >
                        Masuk ke Portal Invoice
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-5 text-center">
            <a href="{{ route('home') }}" class="text-xs font-medium text-slate-600 hover:text-slate-900">
                &larr; Kembali ke Halaman Profil Perusahaan
            </a>
        </div>
    </div>
</body>
</html>
