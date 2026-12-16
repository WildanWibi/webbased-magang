@extends('layouts.app')

@section('title', 'Dashboard Departemen ' . $department->nama)
@section('page-title', 'Departemen ' . $department->nama)
@section('page-subtitle', $department->kode . ' | Kepala: ' . ($department->kepala_departemen ?: 'Belum ditentukan'))

@section('header-actions')
    <a href="{{ route('departments.index') }}"
        class="inline-flex min-h-11 items-center rounded border border-hairline bg-surface px-4 text-sm font-medium text-ink hover:bg-paper">
        Semua Departemen
    </a>
    <a href="{{ route('employees.create', ['department_id' => $department->id]) }}"
        class="inline-flex min-h-11 items-center rounded bg-crimson px-4 text-sm font-semibold text-white transition-colors hover:bg-crimson-hover">
        Tambah Pegawai di Unit Ini
    </a>
@endsection

@section('content')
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

        @if (! $department->status_aktif)
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xs border border-[#9f1239]/30 bg-[#ffe4e6] px-5 py-3 text-sm text-[#9f1239]">
                <span>Departemen ini sedang berstatus <strong>Non-aktif</strong>. Data historis pegawai dan project tetap tersimpan.</span>
                <form method="POST" action="{{ route('departments.toggle-status', $department) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="rounded bg-[#166534] px-3 py-1.5 text-xs font-semibold text-white hover:opacity-90">
                        Aktifkan Kembali
                    </button>
                </form>
            </div>
        @endif

        <section class="grid gap-5 lg:grid-cols-12">
            <div class="flex flex-col justify-between rounded-xs bg-navy-deep p-6 text-white lg:col-span-5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-medium text-[#c4d1e3]">Total Pegawai Departemen</p>
                        <div data-kpi="dept-total-employees" class="mt-2 font-mono text-5xl font-semibold tabular-nums text-white">{{ $totalEmployees }}</div>
                    </div>
                    <span class="rounded-xs border border-white/25 px-2.5 py-1 text-xs font-medium text-white">
                        {{ $department->status_aktif ? 'Unit Aktif' : 'Unit Non-aktif' }}
                    </span>
                </div>
                <p class="mt-5 text-xs leading-relaxed text-[#c4d1e3]">
                    {{ $department->deskripsi ?: 'Belum ada deskripsi unit kerja.' }}
                </p>
            </div>

            <div class="grid divide-y divide-hairline rounded-xs border border-hairline bg-surface sm:grid-cols-3 sm:divide-x sm:divide-y-0 lg:col-span-7">
                <div class="flex flex-col justify-between p-6">
                    <p class="text-xs font-medium text-muted">Pegawai Aktif</p>
                    <div class="mt-4">
                        <div data-kpi="dept-active-employees" class="font-mono text-3xl font-semibold tabular-nums text-ink">{{ $activeEmployees }}</div>
                        <p data-kpi="dept-inactive-meta" class="mt-1 text-xs text-muted">{{ $inactiveEmployees }} non-aktif</p>
                    </div>
                </div>
                <div class="flex flex-col justify-between p-6">
                    <p class="text-xs font-medium text-muted">Rata-rata Gaji Pokok</p>
                    <div class="mt-4">
                        <div data-kpi="dept-avg-salary" class="font-mono text-xl font-semibold tabular-nums text-ink">
                            Rp {{ number_format($averageSalary, 0, ',', '.') }}
                        </div>
                        <p data-kpi="dept-total-payroll" class="mt-1 font-mono text-xs text-muted">Total Rp {{ number_format($totalPayroll, 0, ',', '.') }}</p>
                    </div>
                </div>
                <div class="flex flex-col justify-between p-6">
                    <p class="text-xs font-medium text-muted">Project Unit</p>
                    <div class="mt-4">
                        <div data-kpi="dept-ongoing-projects" class="font-mono text-3xl font-semibold tabular-nums text-steel">
                            {{ $projectStatusBreakdown['Ongoing'] ?? 0 }}
                        </div>
                        <p data-kpi="dept-project-meta" class="mt-1 text-xs text-muted">
                            Ongoing, {{ $projectStatusBreakdown['Done'] ?? 0 }} Done (Total {{ $projects->count() }})
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-12">
            <div class="rounded-xs border border-hairline bg-surface p-6 lg:col-span-6">
                <h2 class="text-base font-bold text-ink">Status Kepegawaian Unit</h2>
                <p class="mt-0.5 text-xs text-muted">Klik irisan untuk memfilter KPI, grafik, dan daftar pegawai unit.</p>
                @if ($totalEmployees > 0)
                    <div class="mt-5 h-56">
                        <canvas id="deptStatusChart" aria-label="Grafik status kepegawaian departemen" role="img"></canvas>
                    </div>
                @else
                    <p class="mt-8 text-sm text-muted">Belum ada data status kepegawaian.</p>
                @endif
            </div>

            <div class="rounded-xs border border-hairline bg-surface p-6 lg:col-span-6">
                <h2 class="text-base font-bold text-ink">Status Project Unit</h2>
                <p class="mt-0.5 text-xs text-muted">Klik irisan untuk memfilter KPI, grafik, dan daftar project unit.</p>
                @if ($projects->isNotEmpty())
                    <div class="mt-5 h-56">
                        <canvas id="deptProjectChart" aria-label="Grafik status project departemen" role="img"></canvas>
                    </div>
                @else
                    <p class="mt-8 text-sm text-muted">Belum ada project untuk ditampilkan.</p>
                @endif
            </div>
        </section>

        <section class="overflow-hidden rounded-xs border border-hairline bg-surface">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline px-6 py-4">
                <div>
                    <h2 class="text-base font-bold text-ink">Daftar Pegawai Departemen {{ $department->nama }}</h2>
                    <p class="text-xs text-muted">Seluruh pegawai yang ditempatkan di unit {{ $department->nama }}.</p>
                </div>
                <a href="{{ route('employees.create', ['department_id' => $department->id]) }}"
                    class="rounded border border-steel/40 bg-steel-soft px-3 py-1.5 text-xs font-semibold text-steel hover:bg-steel hover:text-white">
                    + Tambah Pegawai
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-hairline bg-paper text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-6 py-3">NIP</th>
                            <th class="px-6 py-3">Nama &amp; Jabatan</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Keaktifan</th>
                            <th class="px-6 py-3">Masuk</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline">
                        @forelse ($employees as $emp)
                            <tr data-dept-employee-row
                                data-emp-id="{{ $emp->id }}"
                                data-emp-status="{{ $emp->status_kepegawaian }}"
                                data-emp-active="{{ $emp->status_aktif ? '1' : '0' }}"
                                data-emp-salary="{{ $emp->gaji_pokok }}"
                                class="transition-colors hover:bg-paper/60">
                                <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs text-muted">{{ $emp->nip }}</td>
                                <td class="whitespace-nowrap px-6 py-3.5">
                                    <a href="{{ route('employees.show', $emp) }}" class="font-semibold text-ink hover:text-crimson hover:underline">
                                        {{ $emp->nama_lengkap }}
                                    </a>
                                    <div class="text-xs text-muted">{{ $emp->jabatan }}</div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5">
                                    <x-status-badge type="employment" :value="$emp->status_kepegawaian" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5">
                                    <x-status-badge type="active" :value="$emp->status_aktif" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs tabular-nums text-muted">
                                    {{ $emp->tanggal_masuk->format('d/m/Y') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('employees.show', $emp) }}" class="rounded border border-hairline px-2.5 py-1 text-xs font-medium text-ink hover:bg-paper">Detail</a>
                                        <a href="{{ route('employees.edit', $emp) }}" class="rounded border border-steel/40 bg-steel-soft px-2.5 py-1 text-xs font-semibold text-steel hover:bg-steel hover:text-white">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-muted">
                                    Belum ada pegawai yang ditempatkan di departemen ini.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="dept-employee-filter-empty" class="hidden">
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-muted">
                                Tidak ada pegawai dengan status yang dipilih.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="overflow-hidden rounded-xs border border-hairline bg-surface">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-hairline px-6 py-4">
                <div>
                    <h2 class="text-base font-bold text-ink">Daftar Project Departemen {{ $department->nama }}</h2>
                    <p class="text-xs text-muted">Status pelaksanaan project unit kerja beserta PIC penanggung jawab.</p>
                </div>
                <a href="{{ route('projects.create', ['department_id' => $department->id]) }}"
                    class="rounded border border-steel/40 bg-steel-soft px-3 py-1.5 text-xs font-semibold text-steel hover:bg-steel hover:text-white">
                    + Tambah Project
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-hairline bg-paper text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-6 py-3">Kode &amp; Nama Project</th>
                            <th class="px-6 py-3">PIC</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Target Selesai</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline">
                        @forelse ($projects as $project)
                            <tr data-dept-project-row
                                data-project-status="{{ $project->status }}"
                                data-project-pic-id="{{ $project->pic_employee_id ?? '' }}"
                                class="hover:bg-paper/60">
                                <td class="px-6 py-3.5">
                                    <div class="font-mono text-xs text-muted">{{ $project->kode_project }}</div>
                                    <div class="font-semibold text-ink">{{ $project->nama_project }}</div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-ink">
                                    {{ $project->pic?->nama_lengkap ?: 'Belum ditentukan' }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5">
                                    <x-status-badge type="project" :value="$project->status" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 font-mono text-xs text-muted">
                                    {{ $project->target_selesai->format('d/m/Y') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                    <a href="{{ route('projects.edit', $project) }}" class="rounded border border-steel/40 bg-steel-soft px-2.5 py-1 text-xs font-semibold text-steel hover:bg-steel hover:text-white">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-muted">
                                    Belum ada project tercatat untuk departemen ini.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="dept-project-filter-empty" class="hidden">
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-muted">
                                Tidak ada project dengan status yang dipilih.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script id="dashboard-charts-data" type="application/json">@json($chartData)</script>
@endsection
