@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Ringkasan Kepegawaian')
@section('page-subtitle', 'Data real-time pegawai, departemen, dan project. Klik elemen grafik mana pun untuk memfilter seluruh dashboard.')

@section('header-actions')
    <a href="{{ route('departments.index') }}"
        class="inline-flex min-h-11 items-center rounded border border-hairline bg-surface px-4 text-sm font-medium text-ink hover:bg-paper">
        Kelola Departemen
    </a>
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
        <div id="dashboard-filter-bar"
            class="hidden flex-wrap items-center justify-between gap-3 rounded-xs border border-steel/40 bg-steel-soft px-4 py-3 text-sm"
            role="region" aria-label="Filter grafik aktif" aria-live="polite">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-navy-deep">Filter aktif:</span>
                <div id="dashboard-filter-chips" class="flex flex-wrap items-center gap-2"></div>
            </div>
            <button id="dashboard-filter-reset" type="button"
                class="rounded border border-navy-deep/30 bg-surface px-3 py-1 text-xs font-semibold text-navy-deep transition-colors hover:bg-navy-deep hover:text-white">
                Reset Filter
            </button>
        </div>

        <section class="grid gap-5 lg:grid-cols-12" aria-label="Ringkasan utama pegawai">
            <div class="flex flex-col justify-between rounded-xs bg-navy-deep p-6 text-white lg:col-span-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-medium text-[#c4d1e3]">Total Pegawai Tercatat</p>
                        <div data-kpi="total-employees" class="mt-2 font-mono text-5xl font-semibold tracking-tight tabular-nums text-white">
                            {{ $totalEmployees }}
                        </div>
                    </div>
                    <span data-kpi="active-pct" class="rounded-xs border border-white/25 px-2.5 py-1 font-mono text-xs text-white">
                        {{ $activePct }}% Aktif
                    </span>
                </div>

                <div class="mt-6 space-y-2.5">
                    <div class="flex h-2 w-full overflow-hidden rounded-xs bg-white/15" aria-hidden="true">
                        <div data-kpi="perm-bar" class="bg-white transition-all duration-200" style="width: {{ $permPct }}%"></div>
                        <div data-kpi="contract-bar" class="bg-[#5a84c2] transition-all duration-200" style="width: {{ $contractPct }}%"></div>
                        <div data-kpi="intern-bar" class="bg-crimson transition-all duration-200" style="width: {{ $internPct }}%"></div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-2 font-mono text-xs text-[#c4d1e3]">
                        <span>Tetap: <strong data-kpi="perm-count" class="text-white">{{ $permanentCount }}</strong></span>
                        <span>Kontrak: <strong data-kpi="contract-count" class="text-white">{{ $contractCount }}</strong></span>
                        <span>Magang: <strong data-kpi="intern-count" class="text-white">{{ $internCount }}</strong></span>
                    </div>
                </div>
            </div>

            <div class="grid divide-y divide-hairline rounded-xs border border-hairline bg-surface sm:grid-cols-3 sm:divide-x sm:divide-y-0 lg:col-span-7">
                <div class="flex flex-col justify-between p-6">
                    <p class="text-xs font-medium text-muted">Status Keaktifan</p>
                    <div class="mt-4">
                        <div data-kpi="active-employees" class="font-mono text-3xl font-semibold tabular-nums text-ink">{{ $activeEmployees }}</div>
                        <p data-kpi="active-meta" class="mt-1.5 text-xs text-muted">
                            Pegawai aktif, {{ $inactiveEmployees }} non-aktif
                        </p>
                    </div>
                </div>

                <div class="flex flex-col justify-between p-6">
                    <p class="text-xs font-medium text-muted">Departemen Aktif</p>
                    <div class="mt-4">
                        <div data-kpi="department-count" class="font-mono text-3xl font-semibold tabular-nums text-ink">{{ $activeDepartments }}</div>
                        <p data-kpi="department-meta" class="mt-1.5 text-xs text-muted">
                            Dari {{ $totalDepartments }} unit, terbesar {{ $largestDepartmentName ?: '-' }} ({{ $largestDepartmentTotal }})
                        </p>
                    </div>
                </div>

                <div class="flex flex-col justify-between p-6">
                    <p class="text-xs font-medium text-muted">Status Project</p>
                    <div class="mt-4">
                        <div data-kpi="ongoing-projects" class="font-mono text-3xl font-semibold tabular-nums text-steel">{{ $ongoingProjects }}</div>
                        <p data-kpi="project-meta" class="mt-1.5 text-xs text-muted">
                            Ongoing, {{ $doneProjects }} Done (Total {{ $totalProjects }})
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-12" aria-label="Grafik sebaran pegawai">
            <div class="rounded-xs border border-hairline bg-surface p-6 lg:col-span-7">
                <div class="mb-5 flex flex-wrap items-baseline justify-between gap-2 border-b border-hairline pb-4">
                    <div>
                        <h2 class="text-base font-bold text-ink">Sebaran Pegawai per Departemen</h2>
                        <p class="mt-0.5 text-xs text-muted">Klik batang departemen untuk memfilter. Unit terbanyak ditandai merah.</p>
                    </div>
                    <a href="{{ route('departments.index') }}" class="text-xs font-semibold text-steel hover:underline">
                        Buka dashboard departemen
                    </a>
                </div>
                @if ($totalEmployees > 0)
                    <div class="h-64">
                        <canvas id="departmentChart" aria-label="Grafik jumlah pegawai per departemen" role="img"></canvas>
                    </div>
                @else
                    <p class="py-12 text-center text-sm text-muted">Belum ada data pegawai untuk ditampilkan.</p>
                @endif
            </div>

            <div class="flex flex-col divide-y divide-hairline rounded-xs border border-hairline bg-surface lg:col-span-5">
                <div class="flex-1 p-6">
                    <h2 class="text-base font-bold text-ink">Komposisi Status Kepegawaian</h2>
                    <p class="mt-0.5 text-xs text-muted">Klik irisan atau legenda untuk memfilter status kerja.</p>
                    @if ($totalEmployees > 0)
                        <div class="mt-4 h-44">
                            <canvas id="statusChart" aria-label="Grafik komposisi status kepegawaian" role="img"></canvas>
                        </div>
                    @else
                        <p class="mt-8 text-sm text-muted">Belum ada data status kepegawaian.</p>
                    @endif
                </div>

                <div class="p-6">
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-sm font-bold text-ink">Rasio Jenis Kelamin</h3>
                        <span data-kpi="gender-ratio-text" class="font-mono text-xs text-muted">{{ $maleCount }}L / {{ $femaleCount }}P</span>
                    </div>
                    @if ($totalEmployees > 0)
                        <div class="mt-3 flex h-3 w-full overflow-hidden rounded-xs bg-paper">
                            <button type="button" data-filter-gender="Laki-laki"
                                aria-label="Filter pegawai Laki-laki"
                                class="h-full cursor-pointer bg-steel transition-all duration-200 hover:brightness-110"
                                style="width: {{ $malePct }}%"></button>
                            <button type="button" data-filter-gender="Perempuan"
                                aria-label="Filter pegawai Perempuan"
                                class="h-full cursor-pointer bg-crimson transition-all duration-200 hover:brightness-110"
                                style="width: {{ $femalePct }}%"></button>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between gap-2 text-xs">
                            <button type="button" data-filter-gender="Laki-laki" data-filter-gender-label="Laki-laki"
                                class="flex cursor-pointer items-center gap-1.5 rounded px-1 py-0.5 text-ink transition-opacity hover:underline">
                                <span class="h-2.5 w-2.5 bg-steel" aria-hidden="true"></span>
                                <span>Laki-laki: <strong data-kpi="male-label" class="font-mono">{{ $maleCount }} ({{ $malePct }}%)</strong></span>
                            </button>
                            <button type="button" data-filter-gender="Perempuan" data-filter-gender-label="Perempuan"
                                class="flex cursor-pointer items-center gap-1.5 rounded px-1 py-0.5 text-ink transition-opacity hover:underline">
                                <span class="h-2.5 w-2.5 bg-crimson" aria-hidden="true"></span>
                                <span>Perempuan: <strong data-kpi="female-label" class="font-mono">{{ $femaleCount }} ({{ $femalePct }}%)</strong></span>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-12" aria-label="Status project dan tren penerimaan">
            <div class="rounded-xs border border-hairline bg-surface p-6 lg:col-span-5">
                <div class="mb-5 flex items-baseline justify-between border-b border-hairline pb-4">
                    <div>
                        <h2 class="text-base font-bold text-ink">Status Project Perusahaan</h2>
                        <p class="mt-0.5 text-xs text-muted">Klik irisan untuk melihat PIC project terkait.</p>
                    </div>
                    <a href="{{ route('projects.index') }}" class="text-xs font-semibold text-steel hover:underline">
                        Lihat project
                    </a>
                </div>
                <div class="h-56">
                    <canvas id="projectStatusChart" aria-label="Grafik status project" role="img"></canvas>
                </div>
            </div>

            <div class="rounded-xs border border-hairline bg-surface p-6 lg:col-span-7">
                <div class="mb-5 flex items-baseline justify-between border-b border-hairline pb-4">
                    <div>
                        <h2 class="text-base font-bold text-ink">Tren Penerimaan Pegawai per Tahun</h2>
                        <p data-kpi="salary-summary" class="mt-0.5 text-xs text-muted">Rata-rata gaji pokok: Rp {{ number_format($averageSalary, 0, ',', '.') }} (Total Rp {{ number_format($totalPayroll, 0, ',', '.') }}/bln)</p>
                    </div>
                </div>
                <div class="h-56">
                    <canvas id="hiringTrendChart" aria-label="Grafik tren penerimaan pegawai per tahun" role="img"></canvas>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-xs border border-hairline bg-surface" aria-label="Pegawai terbaru">
            <div class="flex items-center justify-between border-b border-hairline px-6 py-4">
                <div>
                    <h2 class="text-base font-bold text-ink">Pegawai Terbaru</h2>
                    <p data-kpi="recent-subtitle" class="text-xs text-muted">5 entri terakhir yang ditambahkan ke direktori.</p>
                </div>
                <a href="{{ route('employees.index') }}" class="text-xs font-semibold text-steel hover:underline">
                    Lihat semua pegawai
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
                    <tbody id="dashboard-recent-tbody" class="divide-y divide-hairline">
                        @forelse ($recentEmployees as $emp)
                            <tr class="transition-colors hover:bg-paper/60">
                                <td class="whitespace-nowrap px-6 py-3 font-mono text-xs text-muted">{{ $emp->nip }}</td>
                                <td class="whitespace-nowrap px-6 py-3">
                                    <a href="{{ route('employees.show', $emp) }}" class="font-semibold text-ink hover:text-crimson hover:underline">
                                        {{ $emp->nama_lengkap }}
                                    </a>
                                    <div class="text-xs text-muted">{{ $emp->jabatan }}</div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3">
                                    @if ($emp->department)
                                        <a href="{{ route('departments.show', $emp->department) }}" class="text-steel hover:underline">
                                            {{ $emp->departemen }}
                                        </a>
                                    @else
                                        {{ $emp->departemen }}
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-3">
                                    <x-status-badge type="employment" :value="$emp->status_kepegawaian" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-3 text-right font-mono text-xs tabular-nums text-muted">
                                    {{ $emp->tanggal_masuk->format('d/m/Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-sm text-muted">
                                    Belum ada data pegawai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script id="dashboard-charts-data" type="application/json">@json($chartData)</script>
@endsection
