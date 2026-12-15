@extends('layouts.app')

@section('title', 'Data Pegawai')
@section('page-title', 'Direktori Pegawai')
@section('page-subtitle', 'Kelola data karyawan, pencarian NIP, filter unit kerja, dan pembaruan status.')

@section('header-actions')
    <a href="{{ route('employees.create') }}"
        class="inline-flex min-h-11 items-center rounded bg-crimson px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-crimson-hover">
        Tambah Pegawai
    </a>
@endsection

@section('content')
    @php
        $hasFilters = (bool) array_filter($filters, fn ($v) => $v !== null && $v !== '');
    @endphp

    <div class="rounded-xs border border-hairline bg-surface">
        <!-- Integrated Filter Bar -->
        <form method="GET" action="{{ route('employees.index') }}" class="border-b border-hairline bg-paper/60 p-4">
            <div class="grid gap-3 md:grid-cols-12">
                <div class="md:col-span-4">
                    <label for="search" class="sr-only">Cari pegawai</label>
                    <input id="search" name="search" type="text" value="{{ $filters['search'] ?? '' }}"
                        placeholder="Cari NIP, nama, email, atau jabatan..."
                        class="min-h-11 w-full rounded border border-hairline bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/75 focus:border-ink">
                </div>

                <div class="md:col-span-2">
                    <label for="departemen" class="sr-only">Departemen</label>
                    <select id="departemen" name="departemen"
                        class="min-h-11 w-full rounded border border-hairline bg-surface px-3 py-2 text-sm text-ink focus:border-ink">
                        <option value="">Semua Departemen</option>
                        @foreach ($departemenOptions as $dept)
                            <option value="{{ $dept }}" @selected(($filters['departemen'] ?? '') === $dept)>{{ $dept }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="status_kepegawaian" class="sr-only">Status Kepegawaian</label>
                    <select id="status_kepegawaian" name="status_kepegawaian"
                        class="min-h-11 w-full rounded border border-hairline bg-surface px-3 py-2 text-sm text-ink focus:border-ink">
                        <option value="">Semua Status</option>
                        @foreach ($statusKepegawaianOptions as $status)
                            <option value="{{ $status }}" @selected(($filters['status_kepegawaian'] ?? '') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="status_aktif" class="sr-only">Keaktifan</label>
                    <select id="status_aktif" name="status_aktif"
                        class="min-h-11 w-full rounded border border-hairline bg-surface px-3 py-2 text-sm text-ink focus:border-ink">
                        <option value="">Aktif &amp; Non-aktif</option>
                        <option value="1" @selected(($filters['status_aktif'] ?? '') === '1')>Aktif</option>
                        <option value="0" @selected(($filters['status_aktif'] ?? '') === '0')>Non-aktif</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 md:col-span-2">
                    <button type="submit"
                        class="min-h-11 flex-1 rounded bg-ink px-3.5 py-2 text-sm font-semibold text-white transition-colors hover:bg-steel">
                        Terapkan
                    </button>
                    @if ($hasFilters)
                        <a href="{{ route('employees.index') }}"
                            class="inline-flex min-h-11 items-center rounded border border-hairline bg-surface px-3 text-sm font-medium text-ink hover:bg-paper">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <!-- Meta Strip -->
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-hairline px-5 py-3 text-xs text-muted">
            <div>
                Menampilkan <strong class="font-mono text-ink">{{ $employees->count() }}</strong> dari <strong class="font-mono text-ink">{{ $employees->total() }}</strong> pegawai
                @if ($hasFilters)
                    <span>(hasil filter aktif)</span>
                @endif
            </div>
            <div class="font-mono">Halaman {{ $employees->currentPage() }} / {{ $employees->lastPage() }}</div>
        </div>

        <!-- Ledger Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-hairline bg-paper text-xs font-semibold text-muted">
                    <tr>
                        <th class="px-5 py-3">NIP</th>
                        <th class="px-5 py-3">Nama &amp; Kontak</th>
                        <th class="px-5 py-3">Departemen &amp; Jabatan</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Keaktifan</th>
                        <th class="px-5 py-3">Masuk</th>
                        <th class="px-5 py-3 text-right">Gaji Pokok</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-hairline">
                    @forelse ($employees as $employee)
                        <tr class="transition-colors hover:bg-paper/60">
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-medium text-ink">
                                {{ $employee->nip }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <a href="{{ route('employees.show', $employee) }}" class="font-semibold text-ink hover:text-crimson hover:underline">
                                    {{ $employee->nama_lengkap }}
                                </a>
                                <div class="text-xs text-muted">{{ $employee->email }}</div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <div class="font-medium text-ink">{{ $employee->departemen }}</div>
                                <div class="text-xs text-muted">{{ $employee->jabatan }}</div>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                <span class="inline-block rounded-xs border px-2 py-0.5 text-xs font-medium {{ $employee->status_kepegawaian === 'Tetap' ? 'border-steel/30 bg-steel-soft text-steel' : ($employee->status_kepegawaian === 'Kontrak' ? 'border-[#92400e]/30 bg-[#fef3c7] text-[#92400e]' : 'border-[#166534]/30 bg-[#dcfce7] text-[#166534]') }}">
                                    {{ $employee->status_kepegawaian }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5">
                                @if ($employee->status_aktif)
                                    <span class="inline-block rounded-xs border border-[#166534]/30 bg-[#dcfce7] px-2 py-0.5 text-xs font-medium text-[#166534]">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-block rounded-xs border border-[#9f1239]/30 bg-[#ffe4e6] px-2 py-0.5 text-xs font-medium text-[#9f1239]">
                                        Non-aktif
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs tabular-nums text-muted">
                                {{ $employee->tanggal_masuk->format('d/m/Y') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right font-mono text-xs font-medium tabular-nums text-ink">
                                Rp {{ number_format($employee->gaji_pokok, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('employees.show', $employee) }}"
                                        class="rounded border border-hairline bg-surface px-2.5 py-1.5 text-xs font-medium text-ink transition-colors hover:bg-paper">
                                        Detail
                                    </a>
                                    <a href="{{ route('employees.edit', $employee) }}"
                                        class="rounded border border-steel/40 bg-steel-soft px-2.5 py-1.5 text-xs font-semibold text-steel transition-colors hover:bg-steel hover:text-white">
                                        Edit
                                    </a>
                                    <button type="button"
                                        data-delete-trigger
                                        data-delete-url="{{ route('employees.destroy', $employee) }}"
                                        data-employee-name="{{ $employee->nama_lengkap }}"
                                        class="rounded border border-[#9f1239]/30 bg-[#ffe4e6] px-2.5 py-1.5 text-xs font-semibold text-[#9f1239] transition-colors hover:bg-crimson hover:text-white">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                @if ($hasFilters)
                                    <p class="text-sm font-semibold text-ink">Tidak ada pegawai yang cocok dengan filter saat ini.</p>
                                    <p class="mt-1 text-xs text-muted">Ubah kata kunci pencarian atau hapus filter untuk melihat seluruh data.</p>
                                    <a href="{{ route('employees.index') }}"
                                        class="mt-4 inline-flex min-h-11 items-center rounded border border-hairline bg-surface px-4 text-sm font-semibold text-ink hover:bg-paper">
                                        Reset Filter
                                    </a>
                                @else
                                    <p class="text-sm font-semibold text-ink">Direktori pegawai masih kosong.</p>
                                    <p class="mt-1 text-xs text-muted">Mulai tambahkan data pegawai pertama untuk mengaktifkan laporan dashboard.</p>
                                    <a href="{{ route('employees.create') }}"
                                        class="mt-4 inline-flex min-h-11 items-center rounded bg-crimson px-4 text-sm font-semibold text-white hover:bg-crimson-hover">
                                        Tambah Pegawai Pertama
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($employees->hasPages())
            <div class="border-t border-hairline px-5 py-4">
                {{ $employees->links() }}
            </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal (only elevated surface on the page) -->
    <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-ink/60 p-4" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
        <div class="w-full max-w-md rounded-xs border border-hairline bg-surface p-6 shadow-xl">
            <h3 id="delete-modal-title" class="text-lg font-bold text-ink">Hapus Data Pegawai</h3>
            <p class="mt-2 text-sm leading-relaxed text-muted">
                Anda akan menghapus data pegawai <strong id="delete-modal-name" class="text-ink"></strong> dari basis data secara permanen. Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="mt-6 flex justify-end gap-2.5 border-t border-hairline pt-4">
                <button type="button" data-close-delete-modal
                    class="min-h-11 rounded border border-hairline bg-surface px-4 text-sm font-medium text-ink hover:bg-paper">
                    Batal
                </button>
                <form id="delete-modal-form" method="POST" action="" data-loading-submit>
                    @csrf
                    @method('DELETE')
                    <button id="delete-modal-confirm" type="submit" data-loading-text="Menghapus..."
                        class="min-h-11 rounded bg-crimson px-4 text-sm font-semibold text-white hover:bg-crimson-hover">
                        Hapus Permanen
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
