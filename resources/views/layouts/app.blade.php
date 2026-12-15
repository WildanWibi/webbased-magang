<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Indoprima HRIS</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink flex flex-col">
    <a href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-crimson focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white">
        Lompat ke konten utama
    </a>

    <!-- Top Navigation Bar (Indoprima Deep Navy + 2px Indoprima Red Structural Rule) -->
    <header class="sticky top-0 z-30 border-t-2 border-crimson bg-navy-deep text-white">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-baseline gap-2 py-1">
                    <span class="text-base font-bold tracking-tight text-white">INDOPRIMA</span>
                    <span class="font-mono text-xs font-medium text-[#c4d1e3]">HRIS</span>
                </a>

                <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                    <a href="{{ route('dashboard') }}"
                        class="relative flex h-16 items-center px-3 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'text-white' : 'text-[#c4d1e3] hover:text-white' }}">
                        Dashboard
                        @if (request()->routeIs('dashboard'))
                            <span class="absolute inset-x-3 bottom-0 h-0.5 bg-crimson" aria-hidden="true"></span>
                        @endif
                    </a>
                    <a href="{{ route('employees.index') }}"
                        class="relative flex h-16 items-center px-3 text-sm font-medium transition-colors {{ request()->routeIs('employees.*') ? 'text-white' : 'text-[#c4d1e3] hover:text-white' }}">
                        Data Pegawai
                        @if (request()->routeIs('employees.*'))
                            <span class="absolute inset-x-3 bottom-0 h-0.5 bg-crimson" aria-hidden="true"></span>
                        @endif
                    </a>
                </nav>
            </div>

            <div class="hidden items-center gap-4 md:flex">
                <div class="text-right">
                    <div class="text-xs font-semibold text-white">{{ auth()->user()->name }}</div>
                    <div class="font-mono text-[11px] text-[#c4d1e3]">{{ auth()->user()->email }}</div>
                </div>
                <span class="h-6 w-px bg-white/15" aria-hidden="true"></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="rounded border border-white/25 px-3 py-1.5 text-xs font-semibold text-white transition-colors hover:border-crimson hover:bg-crimson">
                        Keluar
                    </button>
                </form>
            </div>

            <button id="mobile-nav-toggle" type="button"
                aria-expanded="false" aria-controls="mobile-nav-menu"
                class="flex h-11 w-11 items-center justify-center rounded text-white hover:bg-white/10 md:hidden"
                aria-label="Buka menu navigasi">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="square" stroke-linejoin="miter" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-nav-menu" class="hidden border-t border-white/10 bg-navy-deep px-4 pb-4 pt-2 md:hidden">
            <nav class="space-y-1" aria-label="Navigasi seluler">
                <a href="{{ route('dashboard') }}"
                    class="flex min-h-11 items-center rounded px-3 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white' : 'text-[#c4d1e3] hover:bg-white/5 hover:text-white' }}">
                    Dashboard
                </a>
                <a href="{{ route('employees.index') }}"
                    class="flex min-h-11 items-center rounded px-3 text-sm font-medium {{ request()->routeIs('employees.*') ? 'bg-white/10 text-white' : 'text-[#c4d1e3] hover:bg-white/5 hover:text-white' }}">
                    Data Pegawai
                </a>
            </nav>
            <div class="mt-3 flex items-center justify-between border-t border-white/10 pt-3">
                <div>
                    <div class="text-xs font-semibold text-white">{{ auth()->user()->name }}</div>
                    <div class="font-mono text-[11px] text-[#c4d1e3]">{{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="min-h-11 rounded border border-white/25 px-4 text-xs font-semibold text-white hover:bg-crimson">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Page Subheader -->
    <div class="border-b border-hairline bg-surface">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-4 py-5 sm:px-6 lg:px-8">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-ink sm:text-2xl">@yield('page-title', 'Dashboard')</h1>
                @hasSection('page-subtitle')
                    <p class="mt-0.5 text-sm text-muted">@yield('page-subtitle')</p>
                @endif
            </div>
            <div class="flex items-center gap-3">
                @yield('header-actions')
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main id="main-content" class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-xs border border-[#166534]/30 bg-[#dcfce7] px-4 py-3 text-sm font-medium text-[#166534]" role="status">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <path stroke-linecap="square" stroke-linejoin="miter" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-hairline bg-surface">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-4 text-xs text-muted sm:px-6 lg:px-8">
            <span>PT. Indoprima Gemilang, Sistem Informasi Manajemen Pegawai</span>
            <span class="font-mono">HRIS v1.0</span>
        </div>
    </footer>
</body>
</html>
