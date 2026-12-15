<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | Indoprima HRIS</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen border-t-4 border-crimson bg-paper text-ink">
    <main class="mx-auto grid min-h-screen max-w-6xl items-center gap-12 px-4 py-10 sm:px-6 lg:grid-cols-12 lg:px-8">
        <!-- Left Context Panel -->
        <section class="space-y-8 lg:col-span-6">
            <div class="space-y-4">
                <div class="flex items-baseline gap-2.5">
                    <span class="text-sm font-bold tracking-tight text-ink">PT. INDOPRIMA GEMILANG</span>
                    <span class="font-mono text-xs text-muted">HRIS</span>
                </div>
                <h1 class="text-3xl font-bold leading-tight tracking-tight text-ink sm:text-4xl">
                    Manajemen Data Pegawai dan Ringkasan SDM
                </h1>
                <p class="max-w-lg text-base leading-relaxed text-muted">
                    Portal internal untuk mencatat data karyawan, memperbarui status kepegawaian, dan memantau sebaran tenaga kerja per departemen.
                </p>
            </div>

            <div class="border-t border-hairline pt-6">
                <dl class="grid gap-4 sm:grid-cols-2">
                    <div class="border-l-2 border-ink pl-3.5">
                        <dt class="text-xs font-semibold text-ink">Dashboard Grafik</dt>
                        <dd class="mt-1 text-xs leading-relaxed text-muted">Sebaran departemen, komposisi status kerja, rasio gender, dan tren rekrutmen tahunan.</dd>
                    </div>
                    <div class="border-l-2 border-steel pl-3.5">
                        <dt class="text-xs font-semibold text-ink">Direktori Pegawai</dt>
                        <dd class="mt-1 text-xs leading-relaxed text-muted">Pencarian NIP/nama, filter unit kerja, serta pengelolaan tambah, ubah, dan hapus data.</dd>
                    </div>
                </dl>
            </div>
        </section>

        <!-- Right Login Ledger -->
        <section class="lg:col-span-6">
            <div class="mx-auto w-full max-w-md rounded-xs border border-hairline bg-surface p-7 sm:p-8">
                <div class="border-b border-hairline pb-4">
                    <h2 class="text-xl font-bold text-ink">Masuk Akun Admin</h2>
                    <p class="mt-1 text-sm text-muted">Masukkan kredensial terdaftar untuk membuka dashboard.</p>
                </div>

                @if (session('status'))
                    <div class="mt-5 rounded-xs border border-[#166534]/30 bg-[#dcfce7] px-3.5 py-2.5 text-sm font-medium text-[#166534]" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-5 rounded-xs border border-[#9f1239]/30 bg-[#ffe4e6] px-3.5 py-2.5 text-sm font-medium text-[#9f1239]" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" data-loading-submit class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                            placeholder="nama@perusahaan.co.id"
                            class="w-full rounded border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-ink">
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-ink">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full rounded border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-ink">
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex min-h-11 cursor-pointer items-center gap-2 text-sm text-muted">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded-xs border-hairline accent-ink">
                            Ingat sesi saya
                        </label>
                    </div>

                    <button type="submit" data-loading-text="Memeriksa akun..."
                        class="min-h-11 w-full rounded bg-crimson px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-crimson-hover">
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="mt-6 border-t border-hairline pt-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-ink">Kredensial Demo</span>
                        <button id="fill-demo-credentials" type="button"
                            class="rounded border border-hairline px-2.5 py-1 text-xs font-semibold text-steel transition-colors hover:border-steel hover:bg-steel-soft">
                            Isi Otomatis
                        </button>
                    </div>
                    <div class="mt-2 space-y-1 font-mono text-xs text-muted">
                        <div>Email: admin@indoprima.co.id</div>
                        <div>Password: password123</div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
