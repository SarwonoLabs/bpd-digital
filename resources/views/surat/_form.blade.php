@php($surat = $surat ?? null)

<div class="col-sm-3">
    <label class="form-label small mb-1">Jenis surat</label>
    <select name="arah" class="form-select form-select-sm" required>
        @foreach (\App\Models\Surat::ARAH as $nilai => $label)
            <option value="{{ $nilai }}" @selected(old('arah', $surat?->arah ?? request('arah')) === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="col-sm-4">
    <label class="form-label small mb-1">Nomor surat</label>
    <input type="text" name="nomor_surat" class="form-control form-control-sm" maxlength="100" required value="{{ old('nomor_surat', $surat?->nomor_surat) }}" placeholder="Contoh: 005/01/2026">
</div>
<div class="col-sm-3">
    <label class="form-label small mb-1">Kode klasifikasi <span class="text-muted">(opsional, Perbup 25/2024)</span></label>
    <input type="text" name="kode_klasifikasi" class="form-control form-control-sm" list="daftarKlasifikasiSurat" maxlength="20" value="{{ old('kode_klasifikasi', $surat?->kode_klasifikasi) }}" placeholder="Contoh: 100.3.3">
    <datalist id="daftarKlasifikasiSurat">
        @foreach (\App\Support\KlasifikasiSurat::daftar() as $kode => $uraian)
            <option value="{{ $kode }}">{{ $uraian }}</option>
        @endforeach
    </datalist>
</div>
<div class="col-sm-2">
    <label class="form-label small mb-1">Tanggal surat</label>
    <input type="date" name="tanggal_surat" class="form-control form-control-sm" required value="{{ old('tanggal_surat', $surat?->tanggal_surat?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
</div>
<div class="col-sm-2">
    <label class="form-label small mb-1" title="Tanggal surat diterima (masuk) atau dikirim (keluar)">Tgl diterima/dikirim</label>
    <input type="date" name="tanggal_agenda" class="form-control form-control-sm" value="{{ old('tanggal_agenda', $surat?->tanggal_agenda?->format('Y-m-d')) }}">
</div>
<div class="col-sm-6">
    <label class="form-label small mb-1">Perihal</label>
    <input type="text" name="perihal" class="form-control form-control-sm" maxlength="255" required value="{{ old('perihal', $surat?->perihal) }}">
</div>
<div class="col-sm-6">
    <label class="form-label small mb-1">Dari siapa (masuk) / kepada siapa (keluar)</label>
    <input type="text" name="asal_tujuan" class="form-control form-control-sm" maxlength="150" required value="{{ old('asal_tujuan', $surat?->asal_tujuan) }}" placeholder="Contoh: Kepala Desa, Camat Padamara">
</div>
<div class="col-12">
    <label class="form-label small mb-1">Isi singkat <span class="text-muted">(untuk buku agenda)</span></label>
    <textarea name="isi_ringkas" class="form-control form-control-sm" rows="2" maxlength="2000">{{ old('isi_ringkas', $surat?->isi_ringkas) }}</textarea>
</div>
<div class="col-sm-6">
    <label class="form-label small mb-1">Alamat tujuan <span class="text-muted">(surat keluar)</span></label>
    <input type="text" name="alamat_tujuan" class="form-control form-control-sm" maxlength="255" value="{{ old('alamat_tujuan', $surat?->alamat_tujuan) }}">
</div>
<div class="col-sm-6">
    <label class="form-label small mb-1">Terkait kegiatan/rapat <span class="text-muted">(mis. surat undangan)</span></label>
    <select name="rapat_id" class="form-select form-select-sm">
        <option value="">— Tidak terkait —</option>
        @foreach ($rapatList as $r)
            <option value="{{ $r->id }}" @selected((int) old('rapat_id', $surat?->rapat_id) === $r->id)>{{ $r->tanggal->format('d/m/Y') }} — {{ \Illuminate\Support\Str::limit($r->judul, 60) }}</option>
        @endforeach
    </select>
</div>

<div class="col-sm-3">
    <label class="form-label small mb-1">Sifat <span class="text-muted">(surat masuk)</span></label>
    <select name="sifat" class="form-select form-select-sm">
        @foreach (\App\Models\Surat::SIFAT as $nilai => $label)
            <option value="{{ $nilai }}" @selected(old('sifat', $surat?->sifat ?? 'biasa') === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="col-sm-5">
    <label class="form-label small mb-1">Disposisi <span class="text-muted">(opsional, isi/instruksi)</span></label>
    <input type="text" name="disposisi" class="form-control form-control-sm" maxlength="1000" value="{{ old('disposisi', $surat?->disposisi) }}">
</div>
<div class="col-sm-4">
    <label class="form-label small mb-1">Diteruskan kepada <span class="text-muted">(opsional, surat masuk)</span></label>
    <input type="text" name="diteruskan_kepada" class="form-control form-control-sm" maxlength="255" value="{{ old('diteruskan_kepada', $surat?->diteruskan_kepada) }}" placeholder="Contoh: Sekretaris BPD">
</div>
<div class="col-sm-12">
    <label class="form-label small mb-1">Keterangan <span class="text-muted">(opsional)</span></label>
    <input type="text" name="keterangan" class="form-control form-control-sm" maxlength="255" value="{{ old('keterangan', $surat?->keterangan) }}">
</div>
