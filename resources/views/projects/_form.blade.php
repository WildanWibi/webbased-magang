<x-form-errors />

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="kode_project" class="mb-1.5 block text-sm font-medium text-ink">Kode Project <span class="text-crimson">*</span></label>
        <input id="kode_project" name="kode_project" type="text" required
            value="{{ old('kode_project', $project->kode_project ?? ($suggestedCode ?? '')) }}"
            placeholder="PRJ-2026-09"
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 font-mono text-sm text-ink focus:border-ink {{ $errors->has('kode_project') ? 'border-crimson' : 'border-hairline' }}">
    </div>

    <div>
        <label for="nama_project" class="mb-1.5 block text-sm font-medium text-ink">Nama Project <span class="text-crimson">*</span></label>
        <input id="nama_project" name="nama_project" type="text" required
            value="{{ old('nama_project', $project->nama_project ?? '') }}"
            placeholder="Masukkan nama project"
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 text-sm text-ink focus:border-ink {{ $errors->has('nama_project') ? 'border-crimson' : 'border-hairline' }}">
    </div>

    <div>
        <label for="department_id" class="mb-1.5 block text-sm font-medium text-ink">Departemen <span class="text-crimson">*</span></label>
        <select id="department_id" name="department_id" required
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 text-sm text-ink focus:border-ink {{ $errors->has('department_id') ? 'border-crimson' : 'border-hairline' }}">
            <option value="">Pilih departemen</option>
            @foreach ($departments as $dept)
                <option value="{{ $dept->id }}" @selected((string) old('department_id', $project->department_id ?? ($selectedDepartmentId ?? '')) === (string) $dept->id)>
                    {{ $dept->nama }}{{ $dept->status_aktif ? '' : ' (Non-aktif)' }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="pic_employee_id" class="mb-1.5 block text-sm font-medium text-ink">PIC Pegawai</label>
        <select id="pic_employee_id" name="pic_employee_id"
            class="min-h-11 w-full rounded border border-hairline bg-surface px-3.5 py-2 text-sm text-ink focus:border-ink">
            <option value="">Belum ditentukan</option>
            @foreach ($employees as $emp)
                <option value="{{ $emp->id }}" @selected((string) old('pic_employee_id', $project->pic_employee_id ?? '') === (string) $emp->id)>
                    {{ $emp->nama_lengkap }} ({{ $emp->departemen }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label for="status" class="mb-1.5 block text-sm font-medium text-ink">Status Project <span class="text-crimson">*</span></label>
        <select id="status" name="status" required
            class="min-h-11 w-full rounded border border-hairline bg-surface px-3.5 py-2 text-sm text-ink focus:border-ink">
            @foreach ($statusOptions as $st)
                <option value="{{ $st }}" @selected(old('status', $project->status ?? 'Ongoing') === $st)>{{ $st }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="tanggal_mulai" class="mb-1.5 block text-sm font-medium text-ink">Tanggal Mulai <span class="text-crimson">*</span></label>
        <input id="tanggal_mulai" name="tanggal_mulai" type="date" required
            value="{{ old('tanggal_mulai', isset($project) ? $project->tanggal_mulai->format('Y-m-d') : now()->format('Y-m-d')) }}"
            class="min-h-11 w-full rounded border border-hairline bg-surface px-3.5 py-2 font-mono text-sm text-ink focus:border-ink">
    </div>

    <div>
        <label for="target_selesai" class="mb-1.5 block text-sm font-medium text-ink">Target Selesai <span class="text-crimson">*</span></label>
        <input id="target_selesai" name="target_selesai" type="date" required
            value="{{ old('target_selesai', isset($project) ? $project->target_selesai->format('Y-m-d') : now()->addMonths(2)->format('Y-m-d')) }}"
            class="min-h-11 w-full rounded border border-hairline bg-surface px-3.5 py-2 font-mono text-sm text-ink focus:border-ink">
    </div>

    <div class="md:col-span-2">
        <label for="deskripsi" class="mb-1.5 block text-sm font-medium text-ink">Deskripsi Project</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Ruang lingkup atau catatan project (opsional)"
            class="w-full rounded border border-hairline bg-surface px-3.5 py-2.5 text-sm text-ink focus:border-ink">{{ old('deskripsi', $project->deskripsi ?? '') }}</textarea>
    </div>
</div>
