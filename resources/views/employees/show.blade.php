@extends('layouts.app')

@section('title', 'Detail Pegawai')
@section('page-title', $employee->nama_lengkap)
@section('page-subtitle', $employee->jabatan . ', Departemen ' . $employee->departemen)

@section('header-actions')
    <a href="{{ route('employees.index') }}"
        class="inline-flex min-h-11 items-center rounded border border-hairline bg-surface px-4 text-sm font-medium text-ink hover:bg-paper">
        Kembali
    </a>
    <a href="{{ route('employees.edit', $employee) }}"
        class="inline-flex min-h-11 items-center rounded bg-crimson px-4 text-sm font-semibold text-white transition-colors hover:bg-crimson-hover">
        Edit Data
    </a>
@endsection

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div class="overflow-hidden rounded-xs border border-hairline bg-surface">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-hairline bg-navy-deep px-6 py-5 text-white">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xs border border-white/25 bg-white/10 font-mono text-base font-semibold text-white">
                        {{ $employee->inisial }}
                    </div>
                    <div>
                        <div class="font-mono text-xs text-[#c4d1e3]">{{ $employee->nip }}</div>
                        <h2 class="text-lg font-bold text-white">{{ $employee->nama_lengkap }}</h2>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-xs border border-white/25 px-2.5 py-1 text-xs font-medium text-white">
                        {{ $employee->status_kepegawaian }}
                    </span>
                    <span class="rounded-xs px-2.5 py-1 text-xs font-semibold {{ $employee->status_aktif ? 'bg-[#dcfce7] text-[#166534]' : 'bg-[#ffe4e6] text-[#9f1239]' }}">
                        {{ $employee->status_aktif ? 'Aktif' : 'Non-aktif' }}
                    </span>
                </div>
            </div>

            <dl class="grid divide-y divide-hairline sm:grid-cols-2 sm:divide-y-0">
                <div class="border-b border-hairline p-6 sm:border-r">
                    <dt class="text-xs font-medium text-muted">Email Perusahaan</dt>
                    <dd class="mt-1 text-sm font-medium text-ink">{{ $employee->email }}</dd>
                </div>
                <div class="border-b border-hairline p-6">
                    <dt class="text-xs font-medium text-muted">Nomor Telepon</dt>
                    <dd class="mt-1 font-mono text-sm font-medium tabular-nums text-ink">{{ $employee->no_telepon }}</dd>
                </div>
                <div class="border-b border-hairline p-6 sm:border-r">
                    <dt class="text-xs font-medium text-muted">Departemen &amp; Jabatan</dt>
                    <dd class="mt-1 text-sm font-medium text-ink">
                        @if ($employee->department)
                            <a href="{{ route('departments.show', $employee->department) }}" class="text-steel hover:underline">
                                {{ $employee->departemen }}
                            </a>, {{ $employee->jabatan }}
                        @else
                            {{ $employee->departemen }}, {{ $employee->jabatan }}
                        @endif
                    </dd>
                </div>
                <div class="border-b border-hairline p-6">
                    <dt class="text-xs font-medium text-muted">Jenis Kelamin</dt>
                    <dd class="mt-1 text-sm font-medium text-ink">{{ $employee->jenis_kelamin }}</dd>
                </div>
                <div class="border-b border-hairline p-6 sm:border-r">
                    <dt class="text-xs font-medium text-muted">Tanggal Masuk</dt>
                    <dd class="mt-1 font-mono text-sm font-medium tabular-nums text-ink">{{ $employee->tanggal_masuk->format('d F Y') }}</dd>
                </div>
                <div class="border-b border-hairline p-6">
                    <dt class="text-xs font-medium text-muted">Gaji Pokok</dt>
                    <dd class="mt-1 font-mono text-base font-semibold tabular-nums text-ink">Rp {{ number_format($employee->gaji_pokok, 0, ',', '.') }}</dd>
                </div>
                <div class="p-6 sm:col-span-2">
                    <dt class="text-xs font-medium text-muted">Alamat Domisili</dt>
                    <dd class="mt-1 text-sm leading-relaxed text-ink">{{ $employee->alamat ?: 'Belum diisi' }}</dd>
                </div>
            </dl>
        </div>

        <div class="overflow-hidden rounded-xs border border-hairline bg-surface">
            <div class="border-b border-hairline px-6 py-4">
                <h3 class="text-base font-bold text-ink">Project yang Ditangani (PIC)</h3>
                <p class="text-xs text-muted">Daftar project di mana pegawai ini menjadi penanggung jawab.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-hairline bg-paper text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-6 py-3">Kode &amp; Nama Project</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Target Selesai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline">
                        @forelse ($employee->projects as $project)
                            <tr>
                                <td class="px-6 py-3.5">
                                    <div class="font-mono text-xs text-muted">{{ $project->kode_project }}</div>
                                    <div class="font-semibold text-ink">{{ $project->nama_project }}</div>
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5">
                                    <x-status-badge type="project" :value="$project->status" />
                                </td>
                                <td class="whitespace-nowrap px-6 py-3.5 text-right font-mono text-xs text-muted">{{ $project->target_selesai->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-sm text-muted">
                                    Pegawai ini belum ditugaskan sebagai PIC project.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
