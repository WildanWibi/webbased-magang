@extends('layouts.app')

@section('title', 'Tambah Pegawai')
@section('page-title', 'Tambah Pegawai Baru')
@section('page-subtitle', 'Lengkapi identitas, penempatan departemen, dan status kepegawaian.')

@section('header-actions')
    <a href="{{ route('employees.index') }}"
        class="inline-flex min-h-11 items-center rounded border border-hairline bg-surface px-4 text-sm font-medium text-ink hover:bg-paper">
        Kembali ke Direktori
    </a>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('employees.store') }}" data-loading-submit class="rounded-xs border border-hairline bg-surface p-6 sm:p-8">
            @csrf

            @include('employees._form')

            <div class="mt-8 flex items-center justify-end gap-3 border-t border-hairline pt-5">
                <a href="{{ route('employees.index') }}"
                    class="inline-flex min-h-11 items-center rounded border border-hairline bg-surface px-4 text-sm font-medium text-ink hover:bg-paper">
                    Batal
                </a>
                <button type="submit" data-loading-text="Menyimpan..."
                    class="min-h-11 rounded bg-crimson px-5 text-sm font-semibold text-white transition-colors hover:bg-crimson-hover">
                    Simpan Data Pegawai
                </button>
            </div>
        </form>
    </div>
@endsection
