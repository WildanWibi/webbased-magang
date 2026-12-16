@extends('layouts.app')

@section('title', 'Departemen')
@section('page-title', 'Manajemen Departemen')
@section('page-subtitle', 'Kelola unit kerja, buka dashboard per departemen, dan aktifkan atau nonaktifkan departemen tanpa menghapus riwayat.')

@section('header-actions')
    <a href="{{ route('departments.create') }}"
        class="inline-flex min-h-11 items-center rounded bg-crimson px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-crimson-hover">
        Tambah Departemen
    </a>
@endsection

@section('content')
    @php
        $hasFilters = (bool) array_filter($filters, fn ($v) => $v !== null && $v !== '');
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-xs border border-hairline bg-surface p-4">
            <div class="flex flex-wrap items-center gap-6 text-sm">
                <div>
                    <span class="text-muted">Total Departemen:</span>
                    <strong class="ml-1 font-mono text-ink">{{ $activeCount + $inactiveCount }}</strong>
                </div>
                <div>
                    <span class="text-muted">Aktif:</span>
                    <strong class="ml-1 font-mono text-[#166534]">{{ $activeCount }}</strong>
                </div>
                <div>
                    <span class="text-muted">Non-aktif:</span>
                    <strong class="ml-1 font-mono text-[#9f1239]">{{ $inactiveCount }}</strong>
                </div>
            </div>

            <form method="GET" action="{{ route('departments.index') }}" class="flex flex-wrap items-center gap-2">
                <label for="search" class="sr-only">Cari departemen</label>
                <input id="search" name="search" type="text" value="{{ $filters['search'] ?? '' }}"
                    placeholder="Cari kode, nama, atau kepala..."
                    class="min-h-11 rounded border border-hairline bg-surface px-3 py-2 text-sm text-ink placeholder:text-muted/75 focus:border-ink">

                <label for="status" class="sr-only">Status</label>
                <select id="status" name="status"
                    class="min-h-11 rounded border border-hairline bg-surface px-3 py-2 text-sm text-ink focus:border-ink">
                    <option value="">Semua Status</option>
                    <option value="1" @selected(($filters['status'] ?? '') === '1')>Aktif</option>
                    <option value="0" @selected(($filters['status'] ?? '') === '0')>Non-aktif</option>
                </select>

                <button type="submit"
                    class="min-h-11 rounded bg-ink px-4 text-sm font-semibold text-white hover:bg-steel">
                    Filter
                </button>
                @if ($hasFilters)
                    <a href="{{ route('departments.index') }}"
                        class="inline-flex min-h-11 items-center rounded border border-hairline px-3 text-sm font-medium text-ink hover:bg-paper">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-hidden rounded-xs border border-hairline bg-surface">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-hairline bg-paper text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-4 py-3">Kode &amp; Departemen</th>
                            <th class="px-4 py-3">Kepala Departemen</th>
                            <th class="px-4 py-3 text-center">Pegawai</th>
                            <th class="px-4 py-3 text-center">Project Ongoing</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline">
                        @forelse ($departments as $dept)
                            <tr class="transition-colors {{ $dept->status_aktif ? 'hover:bg-paper/60' : 'bg-paper/40 opacity-80' }}">
                                <td class="px-4 py-4">
                                    <div class="font-mono text-xs text-muted">{{ $dept->kode }}</div>
                                    <a href="{{ route('departments.show', $dept) }}" class="font-bold text-ink hover:text-crimson hover:underline">
                                        {{ $dept->nama }}
                                    </a>
                                    @if ($dept->deskripsi)
                                        <p class="mt-0.5 max-w-xs truncate text-xs text-muted">{{ $dept->deskripsi }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-ink">
                                    {{ $dept->kepala_departemen ?: 'Belum ditentukan' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-center">
                                    <span class="font-mono font-semibold text-ink">{{ $dept->employees_count }}</span>
                                    <div class="text-xs text-muted">{{ $dept->active_employees_count }} aktif</div>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-center">
                                    <span class="font-mono font-semibold text-steel">{{ $dept->ongoing_projects_count }}</span>
                                    <span class="text-xs text-muted">/ {{ $dept->projects_count }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <x-status-badge type="active" :value="$dept->status_aktif" />
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('departments.show', $dept) }}"
                                            class="rounded bg-navy-deep px-2.5 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-steel">
                                            Dashboard
                                        </a>
                                        <a href="{{ route('departments.edit', $dept) }}"
                                            class="rounded border border-steel/40 bg-steel-soft px-2.5 py-1.5 text-xs font-semibold text-steel transition-colors hover:bg-steel hover:text-white">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('departments.toggle-status', $dept) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="rounded border px-2.5 py-1.5 text-xs font-semibold transition-colors {{ $dept->status_aktif ? 'border-[#9f1239]/30 bg-[#ffe4e6] text-[#9f1239] hover:bg-crimson hover:text-white' : 'border-[#166534]/30 bg-[#dcfce7] text-[#166534] hover:bg-[#166534] hover:text-white' }}">
                                                {{ $dept->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-sm text-muted">
                                    Tidak ada departemen yang cocok dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
