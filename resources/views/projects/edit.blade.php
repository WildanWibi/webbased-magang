@extends('layouts.app')

@section('title', 'Edit Project')
@section('page-title', 'Edit Project')
@section('page-subtitle', 'Memperbarui detail dan status project ' . $project->kode_project . '.')

@section('header-actions')
    <a href="{{ route('projects.index') }}"
        class="inline-flex min-h-11 items-center rounded border border-hairline bg-surface px-4 text-sm font-medium text-ink hover:bg-paper">
        Kembali
    </a>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ route('projects.update', $project) }}" data-loading-submit class="rounded-xs border border-hairline bg-surface p-6 sm:p-8">
            @csrf
            @method('PUT')
            @include('projects._form', ['project' => $project])
            <div class="mt-8 flex items-center justify-end gap-3 border-t border-hairline pt-5">
                <a href="{{ route('projects.index') }}"
                    class="inline-flex min-h-11 items-center rounded border border-hairline bg-surface px-4 text-sm font-medium text-ink hover:bg-paper">
                    Batal
                </a>
                <button type="submit" data-loading-text="Menyimpan..."
                    class="min-h-11 rounded bg-crimson px-5 text-sm font-semibold text-white hover:bg-crimson-hover">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
