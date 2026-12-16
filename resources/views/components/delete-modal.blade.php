@props([
    'title' => 'Konfirmasi Hapus',
    'entity' => 'data',
    'confirmLabel' => 'Hapus Permanen',
])

<div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-ink/60 p-4" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
    <div class="w-full max-w-md rounded-xs border border-hairline bg-surface p-6 shadow-xl">
        <h3 id="delete-modal-title" class="text-lg font-bold text-ink">{{ $title }}</h3>
        <p class="mt-2 text-sm leading-relaxed text-muted">
            Anda akan menghapus {{ $entity }} <strong id="delete-modal-name" class="text-ink"></strong> secara permanen. Tindakan ini tidak dapat dibatalkan.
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
                    {{ $confirmLabel }}
                </button>
            </form>
        </div>
    </div>
</div>
