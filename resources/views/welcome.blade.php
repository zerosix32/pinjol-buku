<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Perpustakaan Online') }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; margin: 0; }
            </style>
        @endif
    </head>
    <body class="bg-slate-950 text-slate-100">
        <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(59,130,246,0.18),_transparent_20%),linear-gradient(180deg,_#0f172a_0%,_#020617_60%)]">
            <header class="mx-auto flex max-w-7xl items-center justify-between px-6 py-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <div class="rounded-2xl bg-sky-500/10 px-3 py-2 text-sky-300 ring-1 ring-sky-500/20">Library</div>
                    <div>
                        <h1 class="text-xl font-semibold text-white">Perpustakaan Online</h1>
                    </div>
                </div>
                <nav class="flex items-center gap-3 text-sm text-slate-300">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="rounded-full border border-slate-700 px-4 py-2 transition hover:bg-slate-800/80">Dashboard</a>
                            @if (auth()->user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="rounded-full border border-slate-700 px-4 py-2 transition hover:bg-slate-800/80">Admin</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="rounded-full border border-slate-700 px-4 py-2 transition hover:bg-slate-800/80">Masuk</a>
                            <a href="{{ route('register') }}" class="rounded-full bg-sky-500 px-4 py-2 text-slate-950 transition hover:bg-sky-400">Daftar</a>
                        @endauth
                    @endif
                </nav>
            </header>

            <main class="mx-auto max-w-7xl px-6 pb-16 lg:px-8">
                <section class="grid gap-10 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
                    <div class="max-w-2xl">
                        <p class="inline-flex rounded-full bg-sky-500/10 px-4 py-2 text-sm font-medium text-sky-300">Solusi pinjam buku tanpa antre</p>
                        <h2 class="mt-6 text-5xl font-bold tracking-tight text-white sm:text-6xl">Pinjam buku, baca kapan saja, dari mana saja.</h2>
                        <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">Kelola peminjaman buku sekolah atau perpustakaan dengan tampilan sederhana, informasi langsung, dan proses tanpa ribet.</p>
                        <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-sky-500 px-8 py-4 text-base font-semibold text-slate-950 shadow-lg shadow-sky-500/20 transition hover:bg-sky-400">Mulai Daftar</a>
                            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-full border border-slate-700 bg-slate-900/80 px-8 py-4 text-base font-semibold text-slate-100 transition hover:border-slate-500 hover:bg-slate-800">Masuk ke Akun</a>
                        </div>
                        <div class="mt-12 grid gap-4 sm:grid-cols-3">
                            <div class="rounded-3xl bg-slate-900/80 p-5 ring-1 ring-slate-700/70">
                                <p class="text-sm uppercase tracking-[0.2em] text-sky-300">Aman</p>
                                <p class="mt-3 text-xl font-semibold text-white">Data terlindungi</p>
                            </div>
                            <div class="rounded-3xl bg-slate-900/80 p-5 ring-1 ring-slate-700/70">
                                <p class="text-sm uppercase tracking-[0.2em] text-sky-300">Cepat</p>
                                <p class="mt-3 text-xl font-semibold text-white">Proses pinjam instan</p>
                            </div>
                            <div class="rounded-3xl bg-slate-900/80 p-5 ring-1 ring-slate-700/70">
                                <p class="text-sm uppercase tracking-[0.2em] text-sky-300">Terjangkau</p>
                                <p class="mt-3 text-xl font-semibold text-white">Akses kapan saja</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative overflow-hidden rounded-[2rem] border border-slate-700/70 bg-slate-900/80 p-8 shadow-2xl shadow-slate-950/40">
                        <div class="absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-sky-500/20 to-transparent"></div>
                        <div class="relative space-y-6">
                            <div class="flex items-center justify-between gap-4 rounded-[1.8rem] bg-slate-950/95 p-5 ring-1 ring-slate-700/60">
                                <div>
                                    <p class="text-sm uppercase tracking-[0.2em] text-sky-300">Buku populer</p>
                                    <h3 class="mt-2 text-2xl font-semibold text-white">Rekomendasi minggu ini</h3>
                                </div>
                                <span class="rounded-full bg-slate-800/90 px-4 py-2 text-sm text-slate-300">4.9/5</span>
                            </div>
                            <div class="grid gap-4 sm:grid-cols-2">
                                <article class="space-y-3 rounded-[1.75rem] bg-slate-950/90 p-5 ring-1 ring-slate-700/60">
                                    <p class="text-sm text-slate-400">Pemrograman</p>
                                    <h4 class="text-lg font-semibold text-white">Laravel Modern</h4>
                                    <p class="text-sm leading-6 text-slate-400">Pelajari cara membangun aplikasi dengan fitur pinjaman buku digital.</p>
                                </article>
                                <article class="space-y-3 rounded-[1.75rem] bg-slate-950/90 p-5 ring-1 ring-slate-700/60">
                                    <p class="text-sm text-slate-400">Manajemen</p>
                                    <h4 class="text-lg font-semibold text-white">Atur Koleksi Mudah</h4>
                                    <p class="text-sm leading-6 text-slate-400">Lihat status buku tersedia dan peminjaman langsung di dashboard.</p>
                                </article>
                                <article class="space-y-3 rounded-[1.75rem] bg-slate-950/90 p-5 ring-1 ring-slate-700/60">
                                    <p class="text-sm text-slate-400">Desain</p>
                                    <h4 class="text-lg font-semibold text-white">Baca & Pinjam</h4>
                                    <p class="text-sm leading-6 text-slate-400">Akses koleksi dengan lebih cepat dan antarmuka yang bersih.</p>
                                </article>
                                <article class="space-y-3 rounded-[1.75rem] bg-slate-950/90 p-5 ring-1 ring-slate-700/60">
                                    <p class="text-sm text-slate-400">Laporan</p>
                                    <h4 class="text-lg font-semibold text-white">Riwayat Transaksi</h4>
                                    <p class="text-sm leading-6 text-slate-400">Laporan peminjaman dan pengembalian tersedia kapan saja.</p>
                                </article>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mt-16 rounded-[2rem] bg-slate-900/85 p-10 ring-1 ring-slate-700/80">
                    <div class="flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <p class="text-sm uppercase tracking-[0.3em] text-sky-300">Fitur Utama</p>
                            <h3 class="mt-4 text-3xl font-semibold text-white">Semua kebutuhan pinjam buku dikelola satu tempat.</h3>
                        </div>
                        <div class="grid max-w-xl grid-cols-1 gap-4 sm:grid-cols-3">
                            <div class="rounded-3xl bg-slate-950/90 p-6 text-center ring-1 ring-slate-700/60">
                                <p class="text-sm font-medium text-sky-200">Tidak perlu antri</p>
                                <p class="mt-3 text-lg font-semibold text-white">Pinjam dengan cepat</p>
                            </div>
                            <div class="rounded-3xl bg-slate-950/90 p-6 text-center ring-1 ring-slate-700/60">
                                <p class="text-sm font-medium text-sky-200">Detail Buku</p>
                                <p class="mt-3 text-lg font-semibold text-white">Informasi lengkap</p>
                            </div>
                            <div class="rounded-3xl bg-slate-950/90 p-6 text-center ring-1 ring-slate-700/60">
                                <p class="text-sm font-medium text-sky-200">Riwayat</p>
                                <p class="mt-3 text-lg font-semibold text-white">Catatan pinjam</p>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
