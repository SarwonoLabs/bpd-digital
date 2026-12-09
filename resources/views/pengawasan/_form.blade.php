@php($kegiatan = $kegiatan ?? null)

<div class="mb-3">
    <label class="form-label small">Nama Kegiatan</label>
    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $kegiatan?->nama) }}" required maxlength="150" placeholder="Contoh: Pembangunan Jalan Dusun Krajan">
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Lokasi</label>
    <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $kegiatan?->lokasi) }}" required maxlength="255" placeholder="Contoh: Dusun Krajan RT 02">
    @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Deskripsi</label>
    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3" required maxlength="3000">{{ old('deskripsi', $kegiatan?->deskripsi) }}</textarea>
    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Sumber Dana <span class="text-muted">(opsional)</span></label>
    <input type="text" name="sumber_dana" class="form-control @error('sumber_dana') is-invalid @enderror" value="{{ old('sumber_dana', $kegiatan?->sumber_dana) }}" maxlength="150" placeholder="Contoh: APBDes 2026">
    @error('sumber_dana')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-2 mb-3">
    <div class="col-sm-6">
        <label class="form-label small">Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai', $kegiatan?->tanggal_mulai?->format('Y-m-d')) }}" required>
        @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-6">
        <label class="form-label small">Rencana Selesai <span class="text-muted">(opsional)</span></label>
        <input type="date" name="tanggal_selesai_rencana" class="form-control @error('tanggal_selesai_rencana') is-invalid @enderror" value="{{ old('tanggal_selesai_rencana', $kegiatan?->tanggal_selesai_rencana?->format('Y-m-d')) }}">
        @error('tanggal_selesai_rencana')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

@if ($kegiatan)
    <div class="mb-3">
        <label class="form-label small">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (\App\Models\KegiatanPembangunan::STATUS as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $kegiatan->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
@endif
