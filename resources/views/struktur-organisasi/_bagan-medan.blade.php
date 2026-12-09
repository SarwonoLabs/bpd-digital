<div class="col-sm-4">
    <input type="text" name="jabatan" class="form-control form-control-sm" placeholder="Jabatan (mis. Wakil Ketua)" maxlength="100" required value="{{ $k?->jabatan }}">
</div>
<div class="col-sm-4">
    <input type="text" name="nama" class="form-control form-control-sm" placeholder="Nama" maxlength="150" required value="{{ $k?->nama }}">
</div>
<div class="col-4 col-sm-1">
    <input type="number" name="baris" class="form-control form-control-sm" placeholder="Baris" min="1" max="{{ \App\Models\StrukturBpd::BARIS_MAKS }}" required value="{{ $k?->baris ?? 1 }}" title="Baris (1 paling atas)">
</div>
<div class="col-4 col-sm-1">
    <input type="number" name="urutan" class="form-control form-control-sm" placeholder="Urut" min="0" value="{{ $k?->urutan }}" title="Urutan dari kiri">
</div>
<div class="col-4 col-sm-2">
    <select name="jenis" class="form-select form-select-sm" required>
        @foreach (\App\Models\StrukturBpd::JENIS as $nilai => $label)
            <option value="{{ $nilai }}" @selected(($k?->jenis ?? 'inti') === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="col-sm-8">
    <input type="file" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" title="Foto (opsional, maks 2 MB)">
</div>
@if ($k?->foto)
    <div class="col-sm-4 d-flex align-items-center">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapusFoto{{ $k->id }}">
            <label class="form-check-label small" for="hapusFoto{{ $k->id }}">Hapus foto saat ini</label>
        </div>
    </div>
@endif
<div class="col-sm-6">
    <input type="text" name="alamat" class="form-control form-control-sm" placeholder="Alamat rumah (opsional, tidak tampil di publik)" maxlength="255" value="{{ $k?->alamat }}">
</div>
<div class="col-sm-3">
    <input type="text" name="dusun" class="form-control form-control-sm" placeholder="Asal Kadus/Dusun (mis. Kadus 2)" maxlength="100" value="{{ $k?->dusun }}" title="Pengurus ini berasal dari kadus/dusun mana (opsional, tidak tampil di publik)">
</div>
<div class="col-sm-3">
    <input type="tel" inputmode="tel" data-hanya-telepon pattern="[0-9+\-\s().]*" title="Hanya angka (boleh diawali +, spasi, tanda - atau kurung)" name="no_hp" class="form-control form-control-sm" placeholder="No. HP (opsional)" maxlength="30" value="{{ $k?->no_hp }}">
</div>
