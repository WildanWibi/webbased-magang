@extends('layouts.app')

@section('title', 'Daftar Project')
@section('page-title', 'Daftar Project')
@section('page-subtitle', 'Pantau daftar project lintas departemen beserta status pelaksanaan dan PIC.')

@section('header-actions')
    <a href="{{ route('projects.create') }}"
        class="inline-flex min-h-11 items-center rounded bg-crimson px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-crimson-hover">
        Tambah Project
    </a>
@endsection

@section('content')
    @php
        $hasFilters = (bool) array_filter($filters, fn ($v) => $v !== null && $v !== '');
    @endphp

    <div class="space-y-6">
        <div class="grid divide-y divide-hairline rounded-xs border border-hairline bg-surface sm:grid-cols-4 sm:divide-x sm:divide-y-0">
            @foreach ($statusOptions as $st)
                <div class="p-4">
                    <p class="text-xs font-medium text-muted">{{ $st }}</p>
                    <div class="mt-1.5 font-mono text-2xl font-semibold tabular-nums {{ $st === 'Done' ? 'text-[#166534]' : ($st === 'Ongoing' ? 'text-steel' : ($st === 'Ditunda' ? 'text-crimson' : 'text-ink')) }}">
                        {{ (int) ($statusCounts[$st] ?? 0) }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="overflow-hidden rounded-xs border border-hairline bg-surface">
            <form method="GET" action="{{ route('projects.index') }}" class="border-b border-hairline bg-paper/60 p-4">
                <div class="grid gap-3 md:grid-cols-12">
                    <div class="md:col-span-4">
                        <label for="search" class="sr-only">Cari project</label>
                        <input id="search" name="search" type="text" value="{{ $filters['search'] ?? '' }}"
                            placeholder="Cari kode atau nama project..."
                            class="min-h-11 w-full rounded border border-hairline bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/75 focus:border-ink">
                    </div>

                    <div class="md:col-span-3">
                        <label for="department_id" class="sr-only">Departemen</label>
                        <select id="department_id" name="department_id"
                            class="min-h-11 w-full rounded border border-hairline bg-surface px-3 py-2 text-sm text-ink focus:border-ink">
                            <option value="">Semua Departemen</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}" @selected((string) ($filters['department_id'] ?? '') === (string) $dept->id)>{{ $dept->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label for="status" class="sr-only">Status Project</label>
                        <select id="status" name="status"
                            class="min-h-11 w-full rounded border border-hairline bg-surface px-3 py-2 text-sm text-ink focus:border-ink">
                            <option value="">Semua Status</option>
                            @foreach ($statusOptions as $st)
                                <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2 md:col-span-2">
                        <button type="submit"
                            class="min-h-11 flex-1 rounded bg-ink px-3.5 text-sm font-semibold text-white hover:bg-steel">
                            Filter
                        </button>
                        @if ($hasFilters)
                            <a href="{{ route('projects.index') }}"
                                class="inline-flex min-h-11 items-center rounded border border-hairline bg-surface px-3 text-sm font-medium text-ink hover:bg-paper">
                                Reset
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-hairline bg-paper text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-3.5 py-3 xl:px-4">Kode &amp; Project</th>
                            <th class="whitespace-nowrap px-3.5 py-3 xl:px-4">Departemen</th>
                            <th class="whitespace-nowrap px-3.5 py-3 xl:px-4">PIC</th>
                            <th class="whitespace-nowrap px-3.5 py-3 xl:px-4">Status</th>
                            <th class="whitespace-nowrap px-3.5 py-3 xl:px-4">Target Selesai</th>
                            <th class="whitespace-nowrap px-3.5 py-3 text-right xl:px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline">
                        @forelse ($projects as $project)
                            <tr class="transition-colors hover:bg-paper/60">
                                <td class="px-3.5 py-3.5 xl:px-4">
                                    <div class="font-mono text-xs text-muted">{{ $project->kode_project }}</div>
                                    <div class="max-w-[250px] font-semibold text-ink xl:max-w-sm">{{ $project->nama_project }}</div>
                                    @if ($project->deskripsi)
                                        <p class="mt-0.5 max-w-[250px] truncate text-xs text-muted xl:max-w-sm">{{ $project->deskripsi }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3.5 py-3.5 xl:px-4">
                                    @if ($project->department)
                                        <a href="{{ route('departments.show', $project->department) }}" class="font-medium text-steel hover:underline">
                                            {{ $project->department->nama }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3.5 py-3.5 text-ink xl:px-4">
                                    @if ($project->pic)
                                        <a href="{{ route('employees.show', $project->pic) }}" class="hover:text-crimson hover:underline">
                                            {{ $project->pic->nama_lengkap }}
                                        </a>
                                    @else
                                        <span class="text-muted">Belum ditentukan</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3.5 py-3.5 xl:px-4">
                                    <x-status-badge type="project" :value="$project->status" />
                                </td>
                                <td class="whitespace-nowrap px-3.5 py-3.5 font-mono text-xs tabular-nums text-muted xl:px-4">
                                    {{ $project->target_selesai->format('d/m/Y') }}
                                </td>
                                <td class="whitespace-nowrap px-3.5 py-3.5 text-right xl:px-4">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('projects.edit', $project) }}"
                                            class="rounded border border-steel/40 bg-steel-soft px-2.5 py-1.5 text-xs font-semibold text-steel hover:bg-steel hover:text-white">
                                            Edit
                                        </a>
                                        <button type="button"
                                            data-delete-trigger
                                            data-delete-url="{{ route('projects.destroy', $project) }}"
                                            data-delete-label="{{ $project->nama_project }}"
                                            class="rounded border border-[#9f1239]/30 bg-[#ffe4e6] px-2.5 py-1.5 text-xs font-semibold text-[#9f1239] hover:bg-crimson hover:text-white">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-sm text-muted">
                                    Tidak ada project yang cocok dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($projects->hasPages())
                <div class="border-t border-hairline px-5 py-4">
                    {{ $projects->links() }}
                </div>
            @endif
        </div>
    </div>

    <x-delete-modal
        title="Hapus Project"
        entity="project"
        confirm-label="Hapus Project"
    />
@endsection
