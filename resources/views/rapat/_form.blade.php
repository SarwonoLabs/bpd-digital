@php($rapat = $rapat ?? null)

<div class="mb-3">
    <label class="form-label small">Judul Rapat</label>
    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $rapat?->judul) }}" required maxlength="150" placeholder="Contoh: Rapat Koordinasi Bulanan">
    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Jenis</label>
    <select id="selectJenisRapat" name="jenis" class="form-select @error('jenis') is-invalid @enderror" required data-tampil-jika="kegiatan_luar" data-target="#blokPenyelenggara">
        @foreach ($jenisList as $value => $label)
            <option value="{{ $value }}" @selected(old('jenis', $rapat?->jenis) === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div id="blokPenyelenggara" class="mb-3 {{ old('jenis', $rapat?->jenis) === 'kegiatan_luar' ? '' : 'd-none' }}">
    <label class="form-label small">Penyelenggara <span class="text-muted">(pihak yang melaksanakan kegiatan)</span></label>
    <input type="text" name="penyelenggara" class="form-control @error('penyelenggara') is-invalid @enderror" value="{{ old('penyelenggara', $rapat?->penyelenggara) }}" maxlength="150" placeholder="Contoh: Pemerintah Desa Bojanegara / Kecamatan Padamara / Dinas PMD">
    @error('penyelenggara')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text">BPD hadir sebagai undangan. Nanti dapat dilengkapi dokumentasi foto, notulen, dan daftar hadir.</div>
</div>

<div id="blokKategoriMusdes" class="mb-3 {{ old('jenis', $rapat?->jenis) === 'musyawarah_desa' ? '' : 'd-none' }}">
    <label class="form-label small">Kategori Musdes <span class="text-muted">(untuk Buku Keputusan Musyawarah Desa / Musrenbangdes)</span></label>
    <select name="kategori_musdes" class="form-select @error('kategori_musdes') is-invalid @enderror">
        @foreach (\App\Models\Rapat::KATEGORI_MUSDES as $value => $label)
            <option value="{{ $value }}" @selected(old('kategori_musdes', $rapat?->kategori_musdes ?? \App\Models\Rapat::KATEGORI_MUSDES_STRATEGIS) === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('kategori_musdes')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<script nonce="{{ csp_nonce() }}">
    document.getElementById('selectJenisRapat')?.addEventListener('change', function (e) {
        document.getElementById('blokKategoriMusdes')?.classList.toggle('d-none', e.target.value !== 'musyawarah_desa');
    });
</script>

<div class="row g-2 mb-3">
    <div class="col-sm-4">
        <label class="form-label small">Tanggal</label>
        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $rapat?->tanggal?->format('Y-m-d')) }}" required>
        @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-4">
        <label class="form-label small">Waktu Mulai</label>
        <input type="time" name="waktu_mulai" class="form-control @error('waktu_mulai') is-invalid @enderror" value="{{ old('waktu_mulai', $rapat?->waktu_mulai ? \Illuminate\Support\Carbon::parse($rapat->waktu_mulai)->format('H:i') : '') }}" required>
        @error('waktu_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-sm-4">
        <label class="form-label small">Waktu Selesai <span class="text-muted">(opsional)</span></label>
        <input type="time" name="waktu_selesai" class="form-control @error('waktu_selesai') is-invalid @enderror" value="{{ old('waktu_selesai', $rapat?->waktu_selesai ? \Illuminate\Support\Carbon::parse($rapat->waktu_selesai)->format('H:i') : '') }}">
        @error('waktu_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label small">Lokasi</label>
    <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $rapat?->lokasi) }}" required maxlength="255" placeholder="Contoh: Balai Desa Bojanegara">
    @error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label class="form-label small">Agenda</label>
    <textarea name="agenda" class="form-control @error('agenda') is-invalid @enderror" rows="4" required maxlength="3000">{{ old('agenda', $rapat?->agenda) }}</textarea>
    @error('agenda')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

@unless ($rapat)
    @include('rapat._pilih-anggota', ['anggotaBagan' => $anggotaBagan, 'id' => 'buat'])

    <div class="mb-4">
        <label class="form-label small">Peserta Luar <span class="text-muted">(opsional, untuk Musdes/kegiatan pihak lain)</span></label>
        <textarea name="eksternal" class="form-control" rows="3" placeholder="Satu nama per baris, contoh:&#10;Pak Slamet (Tokoh Masyarakat)&#10;Bu Sri (Perwakilan Dusun Krajan)"></textarea>
        <div class="form-text">Satu nama per baris. Instansi/keterangan boleh ditulis dalam tanda kurung.</div>
    </div>
@endunless
