<x-form-errors />

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="kode" class="mb-1.5 block text-sm font-medium text-ink">Kode Departemen <span class="text-crimson">*</span></label>
        <input id="kode" name="kode" type="text" required
            value="{{ old('kode', $department->kode ?? ($suggestedCode ?? '')) }}"
            placeholder="Contoh: DEPT-ENG"
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 font-mono text-sm text-ink focus:border-ink {{ $errors->has('kode') ? 'border-crimson' : 'border-hairline' }}">
        @error('kode')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nama" class="mb-1.5 block text-sm font-medium text-ink">Nama Departemen <span class="text-crimson">*</span></label>
        <input id="nama" name="nama" type="text" required
            value="{{ old('nama', $department->nama ?? '') }}"
            placeholder="Masukkan nama departemen"
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 text-sm text-ink focus:border-ink {{ $errors->has('nama') ? 'border-crimson' : 'border-hairline' }}">
        @error('nama')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="kepala_departemen" class="mb-1.5 block text-sm font-medium text-ink">Kepala Departemen</label>
        <input id="kepala_departemen" name="kepala_departemen" type="text"
            value="{{ old('kepala_departemen', $department->kepala_departemen ?? '') }}"
            placeholder="Nama penanggung jawab unit (opsional)"
            class="min-h-11 w-full rounded border border-hairline bg-surface px-3.5 py-2 text-sm text-ink focus:border-ink">
    </div>

    <div>
        <label for="status_aktif" class="mb-1.5 block text-sm font-medium text-ink">Status Departemen <span class="text-crimson">*</span></label>
        <select id="status_aktif" name="status_aktif" required
            class="min-h-11 w-full rounded border border-hairline bg-surface px-3.5 py-2 text-sm text-ink focus:border-ink">
            <option value="1" @selected((string) old('status_aktif', isset($department) ? ($department->status_aktif ? '1' : '0') : '1') === '1')>Aktif</option>
            <option value="0" @selected((string) old('status_aktif', isset($department) ? ($department->status_aktif ? '1' : '0') : '1') === '0')>Non-aktif</option>
        </select>
    </div>

    <div class="md:col-span-2">
        <label for="deskripsi" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi Tugas Unit</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Ringkasan tanggung jawab departemen (opsional)"
            class="w-full rounded border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-ink">{{ old('deskripsi', $department->deskripsi ?? '') }}</textarea>
    </div>
</div>
