@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Ringkasan Kepegawaian')
@section('page-subtitle', 'Data real-time dari basis data pegawai PT. Indoprima Gemilang.')

@section('header-actions')
    <a href="{{ route('employees.create') }}"
        class="inline-flex min-h-11 items-center rounded bg-crimson px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-crimson-hover">
        Tambah Pegawai
    </a>
@endsection

@section('content')
    @php
        $activePct = $totalEmployees > 0 ? round(($activeEmployees / $totalEmployees) * 100) : 0;
        $permPct = $totalEmployees > 0 ? round(($permanentCount / $totalEmployees) * 100) : 0;
        $contractPct = $totalEmployees > 0 ? round(($contractCount / $totalEmployees) * 100) : 0;
        $internPct = $totalEmployees > 0 ? max(0, 100 - $permPct - $contractPct) : 0;
        $malePct = $totalEmployees > 0 ? round(($maleCount / $totalEmployees) * 100) : 0;
        $femalePct = $totalEmployees > 0 ? 100 - $malePct : 0;
    @endphp

    <div class="space-y-8">
        <!-- Band 1: Asymmetric Executive Summary (5-col Dark Focal Anchor + 7-col Architectural Ledger) -->
        <section class="grid gap-5 lg:grid-cols-12" aria-label="Ringkasan utama pegawai">
            <div class="flex flex-col justify-between rounded-xs bg-navy-deep p-6 text-white lg:col-span-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-medium text-[#c4d1e3]">Total Pegawai Tercatat</p>
                        <div class="mt-2 font-mono text-5xl font-semibold tracking-tight tabular-nums text-white">
                            {{ $totalEmployees }}
                        </div>
                    </div>
                    <span class="rounded-xs border border-white/25 px-2.5 py-1 font-mono text-xs text-white">
                        {{ $activePct }}% Aktif
                    </span>
                </div>

                <div class="mt-6 space-y-2.5">
                    @if ($totalEmployees > 0)
                        <div class="flex h-2 w-full overflow-hidden rounded-xs bg-white/15" aria-hidden="true">
                            <div class="bg-white" style="width: {{ $permPct }}%"></div>
                            <div class="bg-[#5a84c2]" style="width: {{ $contractPct }}%"></div>
                            <div class="bg-crimson" style="width: {{ $internPct }}%"></div>
                        </div>
                    @endif
                    <div class="flex flex-wrap items-center justify-between gap-2 font-mono text-xs text-[#c4d1e3]">
                        <span>Tetap: <strong class="text-white">{{ $permanentCount }}</strong></span>
                        <span>Kontrak: <strong class="text-white">{{ $contractCount }}</strong></span>
                        <span>Magang: <strong class="text-white">{{ $internCount }}</strong></span>
                    </div>
                </div>
            </div>

            <div class="grid divide-y divide-hairline rounded-xs border border-hairline bg-surface sm:grid-cols-3 sm:divide-x sm:divide-y-0 lg:col-span-7">
                <div class="flex flex-col justify-between p-6">
                    <p class="text-xs font-medium text-muted">Status Keaktifan</p>
                    <div class="mt-4">
                        <div class="font-mono text-3xl font-semibold tabular-nums text-ink">{{ $activeEmployees }}</div>
                        <p class="mt-1.5 text-xs text-muted">
                            Pegawai aktif, {{ $inactiveEmployees }} non-aktif
                        </p>
                    </div>
                </div>

                <div class="flex flex-col justify-between p-6">
                    <p class="text-xs font-medium text-muted">Unit Departemen</p>
                    <div class="mt-4">
                        <div class="font-mono text-3xl font-semibold tabular-nums text-ink">{{ $departmentCount }}</div>
                        <p class="mt-1.5 text-xs text-muted">
                            @if ($largestDepartmentName)
                                Terbesar: {{ $largestDepartmentName }} ({{ $largestDepartmentTotal }})
                            @else
                                Belum ada departemen
                            @endif
                        </p>
                    </div>
                </div>

                <div class="flex flex-col justify-between p-6">
                    <p class="text-xs font-medium text-muted">Rata-rata Gaji Pokok</p>
                    <div class="mt-4">
                        <div class="font-mono text-xl font-semibold tabular-nums text-ink">
                            Rp {{ number_format($averageSalary, 0, ',', '.') }}
                        </div>
                        <p class="mt-1.5 font-mono text-xs text-muted">
                            Total Rp {{ number_format($totalPayroll, 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Band 2: Asymmetric Analytical Split (7-col Horizontal Bar + 5-col Status & Gender Stack) -->
        <section class="grid gap-6 lg:grid-cols-12" aria-label="Grafik sebaran pegawai">
            <div class="rounded-xs border border-hairline bg-surface p-6 lg:col-span-7">
                <div class="mb-5 flex flex-wrap items-baseline justify-between gap-2 border-b border-hairline pb-4">
                    <div>
                        <h2 class="text-base font-bold text-ink">Sebaran Pegawai per Departemen</h2>
                        <p class="mt-0.5 text-xs text-muted">Unit dengan jumlah pegawai terbanyak ditandai warna merah.</p>
                    </div>
                    <span class="font-mono text-xs text-muted">{{ $departmentCount }} departemen</span>
                </div>
                @if ($totalEmployees > 0)
                    <div class="h-72">
                        <canvas id="departmentChart" aria-label="Grafik jumlah pegawai per departemen" role="img"></canvas>
                    </div>
                @else
                    <div class="flex h-72 flex-col items-center justify-center text-center">
                        <p class="text-sm font-medium text-ink">Belum ada data pegawai untuk ditampilkan.</p>
                        <a href="{{ route('employees.create') }}" class="mt-3 text-sm font-semibold text-crimson hover:underline">
                            Tambah pegawai pertama
                        </a>
                    </div>
                @endif
            </div>

            <div class="flex flex-col divide-y divide-hairline rounded-xs border border-hairline bg-surface lg:col-span-5">
                <div class="flex-1 p-6">
                    <h2 class="text-base font-bold text-ink">Komposisi Status Kepegawaian</h2>
                    <p class="mt-0.5 text-xs text-muted">Perbandingan pegawai Tetap, Kontrak, dan Magang.</p>
                    @if ($totalEmployees > 0)
                        <div class="mt-4 h-48">
                            <canvas id="statusChart" aria-label="Grafik komposisi status kepegawaian" role="img"></canvas>
                        </div>
                    @else
                        <p class="mt-8 text-sm text-muted">Belum ada data status kepegawaian.</p>
                    @endif
                </div>

                <div class="p-6">
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-sm font-bold text-ink">Rasio Jenis Kelamin</h3>
                        <span class="font-mono text-xs text-muted">{{ $maleCount }}L / {{ $femaleCount }}P</span>
                    </div>
                    @if ($totalEmployees > 0)
                        <div class="mt-3 flex h-3 w-full overflow-hidden rounded-xs bg-paper" aria-hidden="true">
                            <div class="bg-steel" style="width: {{ $malePct }}%"></div>
                            <div class="bg-crimson" style="width: {{ $femalePct }}%"></div>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between text-xs">
                            <span class="flex items-center gap-1.5 text-ink">
                                <span class="h-2.5 w-2.5 bg-steel" aria-hidden="true"></span>
                                Laki-laki: <strong class="font-mono">{{ $maleCount }} ({{ $malePct }}%)</strong>
                            </span>
                            <span class="flex items-center gap-1.5 text-ink">
                                <span class="h-2.5 w-2.5 bg-crimson" aria-hidden="true"></span>
                                Perempuan: <strong class="font-mono">{{ $femaleCount }} ({{ $femalePct }}%)</strong>
                            </span>
                        </div>
                    @else
                        <p class="mt-2 text-xs text-muted">Belum ada data jenis kelamin.</p>
                    @endif
                </div>
            </div>
        </section>

        <!-- Band 3: Asymmetric Timeline & Recent Ledger (5-col Hiring Trend + 7-col Recent Employees) -->
        <section class="grid gap-6 lg:grid-cols-12" aria-label="Tren rekrutmen dan data terbaru">
            <div class="rounded-xs border border-hairline bg-surface p-6 lg:col-span-5">
                <div class="mb-5 border-b border-hairline pb-4">
                    <h2 class="text-base font-bold text-ink">Tren Penerimaan per Tahun</h2>
                    <p class="mt-0.5 text-xs text-muted">Jumlah pegawai masuk berdasarkan tahun bergabung.</p>
                </div>
                @if ($totalEmployees > 0)
                    <div class="h-64">
                        <canvas id="hiringTrendChart" aria-label="Grafik tren penerimaan pegawai per tahun" role="img"></canvas>
                    </div>
                @else
                    <div class="flex h-64 items-center justify-center text-sm text-muted">
                        Belum ada data riwayat tahun masuk.
                    </div>
                @endif
            </div>

            <div class="rounded-xs border border-hairline bg-surface lg:col-span-7">
                <div class="flex items-center justify-between border-b border-hairline px-6 py-4">
                    <div>
                        <h2 class="text-base font-bold text-ink">Pegawai Terbaru</h2>
                        <p class="text-xs text-muted">6 entri terakhir dalam direktori.</p>
                    </div>
                    <a href="{{ route('employees.index') }}" class="text-sm font-semibold text-steel hover:underline">
                        Buka semua pegawai
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-hairline bg-paper text-xs font-semibold text-muted">
                            <tr>
                                <th class="px-6 py-3">NIP</th>
                                <th class="px-6 py-3">Nama &amp; Jabatan</th>
                                <th class="px-6 py-3">Departemen</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Masuk</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-hairline">
                            @forelse ($recentEmployees as $emp)
                                <tr class="transition-colors hover:bg-paper/60">
                                    <td class="whitespace-nowrap px-6 py-3 font-mono text-xs text-muted">{{ $emp->nip }}</td>
                                    <td class="whitespace-nowrap px-6 py-3">
                                        <a href="{{ route('employees.show', $emp) }}" class="font-semibold text-ink hover:text-crimson hover:underline">
                                            {{ $emp->nama_lengkap }}
                                        </a>
                                        <div class="text-xs text-muted">{{ $emp->jabatan }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3 text-ink">{{ $emp->departemen }}</td>
                                    <td class="whitespace-nowrap px-6 py-3">
                                        <span class="inline-block rounded-xs border px-2 py-0.5 text-xs font-medium {{ $emp->status_kepegawaian === 'Tetap' ? 'border-steel/30 bg-steel-soft text-steel' : ($emp->status_kepegawaian === 'Kontrak' ? 'border-[#92400e]/30 bg-[#fef3c7] text-[#92400e]' : 'border-[#166534]/30 bg-[#dcfce7] text-[#166534]') }}">
                                            {{ $emp->status_kepegawaian }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-3 text-right font-mono text-xs tabular-nums text-muted">
                                        {{ $emp->tanggal_masuk->format('d/m/Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-sm text-muted">
                                        Belum ada data pegawai. Tambahkan pegawai baru untuk mulai mengisi direktori.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <script id="dashboard-charts-data" type="application/json">@json($chartData)</script>
@endsection
