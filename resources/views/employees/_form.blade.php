@if ($errors->any())
    <div class="mb-6 rounded-xs border border-[#9f1239]/30 bg-[#ffe4e6] px-4 py-3 text-sm text-[#9f1239]" role="alert">
        <p class="font-semibold">Periksa kembali isian formulir berikut:</p>
        <ul class="mt-1 list-disc space-y-0.5 pl-5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="nip" class="mb-1.5 block text-sm font-medium text-ink">NIP <span class="text-crimson">*</span></label>
        <input id="nip" name="nip" type="text" required
            value="{{ old('nip', $employee->nip ?? ($suggestedNip ?? '')) }}"
            placeholder="Format: IPG-YYYY-NNN"
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 font-mono text-sm text-ink placeholder:text-muted/70 focus:border-ink {{ $errors->has('nip') ? 'border-crimson' : 'border-hairline' }}">
        @error('nip')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="nama_lengkap" class="mb-1.5 block text-sm font-medium text-ink">Nama Lengkap <span class="text-crimson">*</span></label>
        <input id="nama_lengkap" name="nama_lengkap" type="text" required
            value="{{ old('nama_lengkap', $employee->nama_lengkap ?? '') }}"
            placeholder="Masukkan nama lengkap"
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/70 focus:border-ink {{ $errors->has('nama_lengkap') ? 'border-crimson' : 'border-hairline' }}">
        @error('nama_lengkap')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="mb-1.5 block text-sm font-medium text-ink">Email Perusahaan <span class="text-crimson">*</span></label>
        <input id="email" name="email" type="email" required
            value="{{ old('email', $employee->email ?? '') }}"
            placeholder="nama@perusahaan.co.id"
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/70 focus:border-ink {{ $errors->has('email') ? 'border-crimson' : 'border-hairline' }}">
        @error('email')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="no_telepon" class="mb-1.5 block text-sm font-medium text-ink">Nomor Telepon <span class="text-crimson">*</span></label>
        <input id="no_telepon" name="no_telepon" type="text" required
            value="{{ old('no_telepon', $employee->no_telepon ?? '') }}"
            placeholder="08xxxxxxxxxx"
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 font-mono text-sm text-ink placeholder:text-muted/70 focus:border-ink {{ $errors->has('no_telepon') ? 'border-crimson' : 'border-hairline' }}">
        @error('no_telepon')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="jenis_kelamin" class="mb-1.5 block text-sm font-medium text-ink">Jenis Kelamin <span class="text-crimson">*</span></label>
        <select id="jenis_kelamin" name="jenis_kelamin" required
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 text-sm text-ink focus:border-ink {{ $errors->has('jenis_kelamin') ? 'border-crimson' : 'border-hairline' }}">
            <option value="">Pilih jenis kelamin</option>
            @foreach ($jenisKelaminOptions as $jk)
                <option value="{{ $jk }}" @selected(old('jenis_kelamin', $employee->jenis_kelamin ?? '') === $jk)>{{ $jk }}</option>
            @endforeach
        </select>
        @error('jenis_kelamin')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="departemen" class="mb-1.5 block text-sm font-medium text-ink">Departemen <span class="text-crimson">*</span></label>
        <select id="departemen" name="departemen" required
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 text-sm text-ink focus:border-ink {{ $errors->has('departemen') ? 'border-crimson' : 'border-hairline' }}">
            <option value="">Pilih departemen</option>
            @foreach ($departemenOptions as $dept)
                <option value="{{ $dept }}" @selected(old('departemen', $employee->departemen ?? '') === $dept)>{{ $dept }}</option>
            @endforeach
        </select>
        @error('departemen')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="jabatan" class="mb-1.5 block text-sm font-medium text-ink">Jabatan <span class="text-crimson">*</span></label>
        <input id="jabatan" name="jabatan" type="text" required
            value="{{ old('jabatan', $employee->jabatan ?? '') }}"
            placeholder="Masukkan nama jabatan"
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/70 focus:border-ink {{ $errors->has('jabatan') ? 'border-crimson' : 'border-hairline' }}">
        @error('jabatan')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status_kepegawaian" class="mb-1.5 block text-sm font-medium text-ink">Status Kepegawaian <span class="text-crimson">*</span></label>
        <select id="status_kepegawaian" name="status_kepegawaian" required
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 text-sm text-ink focus:border-ink {{ $errors->has('status_kepegawaian') ? 'border-crimson' : 'border-hairline' }}">
            @foreach ($statusKepegawaianOptions as $status)
                <option value="{{ $status }}" @selected(old('status_kepegawaian', $employee->status_kepegawaian ?? 'Tetap') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status_kepegawaian')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="tanggal_masuk" class="mb-1.5 block text-sm font-medium text-ink">Tanggal Masuk <span class="text-crimson">*</span></label>
        <input id="tanggal_masuk" name="tanggal_masuk" type="date" required
            value="{{ old('tanggal_masuk', isset($employee) ? $employee->tanggal_masuk->format('Y-m-d') : now()->format('Y-m-d')) }}"
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 font-mono text-sm text-ink focus:border-ink {{ $errors->has('tanggal_masuk') ? 'border-crimson' : 'border-hairline' }}">
        @error('tanggal_masuk')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="gaji_pokok" class="mb-1.5 block text-sm font-medium text-ink">Gaji Pokok (Rp) <span class="text-crimson">*</span></label>
        <input id="gaji_pokok" name="gaji_pokok" type="number" min="0" step="100000" required
            value="{{ old('gaji_pokok', $employee->gaji_pokok ?? 5000000) }}"
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 font-mono text-sm tabular-nums text-ink focus:border-ink {{ $errors->has('gaji_pokok') ? 'border-crimson' : 'border-hairline' }}">
        @error('gaji_pokok')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="status_aktif" class="mb-1.5 block text-sm font-medium text-ink">Status Keaktifan <span class="text-crimson">*</span></label>
        <select id="status_aktif" name="status_aktif" required
            class="min-h-11 w-full rounded border bg-surface px-3.5 py-2 text-sm text-ink focus:border-ink {{ $errors->has('status_aktif') ? 'border-crimson' : 'border-hairline' }}">
            <option value="1" @selected((string) old('status_aktif', isset($employee) ? ($employee->status_aktif ? '1' : '0') : '1') === '1')>Aktif</option>
            <option value="0" @selected((string) old('status_aktif', isset($employee) ? ($employee->status_aktif ? '1' : '0') : '1') === '0')>Non-aktif</option>
        </select>
        @error('status_aktif')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="alamat" class="mb-1.5 block text-sm font-medium text-ink">Alamat Domisili</label>
        <textarea id="alamat" name="alamat" rows="3" placeholder="Alamat domisili saat ini (opsional)"
            class="w-full rounded border bg-surface px-3.5 py-2.5 text-sm text-ink placeholder:text-muted/70 focus:border-ink {{ $errors->has('alamat') ? 'border-crimson' : 'border-hairline' }}">{{ old('alamat', $employee->alamat ?? '') }}</textarea>
        @error('alamat')
            <p class="mt-1 text-xs font-medium text-crimson">{{ $message }}</p>
        @enderror
    </div>
</div>
