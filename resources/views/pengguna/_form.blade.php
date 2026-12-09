@php($bidangList = $bidangList ?? [])
@php($roleList = $roleList ?? \App\Models\User::ROLES)

<div class="mb-3">
    <label class="form-label small">Nama Lengkap</label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $pengguna?->name) }}" required maxlength="150">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Email</label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $pengguna?->email) }}" required maxlength="150">
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Nomor HP</label>
    <input type="tel" inputmode="tel" data-hanya-telepon pattern="[0-9+\-\s().]*" title="Hanya angka (boleh diawali +, spasi, tanda - atau kurung)" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $pengguna?->no_hp) }}" maxlength="20">
    @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Peran</label>
    <select name="role" class="form-select @error('role') is-invalid @enderror" required>
        <option value="">Pilih peran</option>
        @foreach ($roleList as $value => $label)
            <option value="{{ $value }}" @selected(old('role', $pengguna?->role) === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Jabatan</label>
    <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror" value="{{ old('jabatan', $pengguna?->jabatan) }}" maxlength="100">
    @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Bidang</label>
    <select name="bidang_id" class="form-select @error('bidang_id') is-invalid @enderror">
        <option value="">— Tidak ada —</option>
        @foreach ($bidangList as $bidang)
            <option value="{{ $bidang->id }}" @selected(old('bidang_id', $pengguna?->bidang_id) == $bidang->id)>{{ $bidang->nama_bidang }}</option>
        @endforeach
    </select>
    @error('bidang_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

@unless ($pengguna)
    <div class="alert alert-info small">
        <i class="bi bi-info-circle me-1"></i>
        Kata sandi awal dibuat otomatis dan ditampilkan satu kali setelah akun
        tersimpan. Pengguna wajib menggantinya saat masuk pertama kali.
    </div>
@endunless
