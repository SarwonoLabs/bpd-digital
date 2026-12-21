@php($artikel ??= null)

<div class="mb-3">
    <label class="form-label small">Judul</label>
    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $artikel?->judul) }}" required maxlength="255">
    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Ringkasan <span class="text-muted">(opsional, tampil di daftar &amp; beranda publik)</span></label>
    <textarea name="ringkasan" rows="2" class="form-control @error('ringkasan') is-invalid @enderror" maxlength="500">{{ old('ringkasan', $artikel?->ringkasan) }}</textarea>
    @error('ringkasan')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Isi Artikel</label>
    {{-- "required" sengaja tidak dipasang: TinyMCE menyembunyikan textarea aslinya
         (display:none), dan validasi HTML5 pada elemen tersembunyi membuat
         Chrome diam-diam menolak submit form. Validasi wajib-isi tetap
         dijalankan di server (lihat ArtikelController::validasi()). --}}
    <textarea id="isi_artikel" name="isi" rows="12" class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $artikel?->isi) }}</textarea>
    @error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">Isi akan disaring otomatis saat disimpan — tag/atribut di luar format teks dasar (seperti skrip) tidak akan ikut tersimpan.</div>
</div>

<div class="mb-3">
    <label class="form-label small">Gambar Sampul <span class="text-muted">(opsional)</span></label>
    <div class="d-flex align-items-center gap-3">
        @if ($artikel?->gambar_sampul)
            <img src="{{ $artikel->gambarSampulUrl() }}" alt="Gambar sampul" class="rounded" style="width:5rem;height:3.5rem;object-fit:cover;">
        @endif
        <input type="file" name="gambar_sampul" class="form-control form-control-sm @error('gambar_sampul') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
    </div>
    @error('gambar_sampul')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    <div class="form-text">JPG/PNG/WebP, maks 4 MB. Tampil di halaman publik.</div>
    @if ($artikel?->gambar_sampul)
        <div class="form-check mt-1">
            <input class="form-check-input" type="checkbox" name="hapus_gambar_sampul" value="1" id="hapus_gambar_sampul">
            <label class="form-check-label small" for="hapus_gambar_sampul">Hapus gambar sampul saat ini</label>
        </div>
    @endif
</div>

<div class="row g-3">
    <div class="col-sm-6">
        <label class="form-label small">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (\App\Models\Artikel::STATUS as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('status', $artikel?->status ?? 'draft') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-6">
        <label class="form-label small">Tanggal Terbit <span class="text-muted">(opsional, kosongkan untuk otomatis)</span></label>
        <input type="date" name="tanggal_terbit" class="form-control @error('tanggal_terbit') is-invalid @enderror" value="{{ old('tanggal_terbit', $artikel?->tanggal_terbit?->format('Y-m-d')) }}">
        @error('tanggal_terbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Bisa diisi tanggal di masa depan untuk menjadwalkan terbit.</div>
    </div>
</div>

<script src="{{ asset('vendor/tinymce/tinymce.min.js') }}" nonce="{{ csp_nonce() }}"></script>
<script nonce="{{ csp_nonce() }}">
    tinymce.init({
        selector: '#isi_artikel',
        license_key: 'gpl',
        height: 420,
        menubar: false,
        branding: false,
        promotion: false,
        plugins: 'lists link table code',
        toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link table | code',
    });
</script>
