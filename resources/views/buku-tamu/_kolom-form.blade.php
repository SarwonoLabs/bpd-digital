@php($item = $item ?? null)

<div class="row g-2 mb-3">
    <div class="col-sm-6">
        <label class="form-label small">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ $item?->tanggal?->format('Y-m-d') }}" required>
    </div>
    <div class="col-sm-6">
        <label class="form-label small">Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ $item?->nama }}" required maxlength="255">
    </div>
</div>
<div class="row g-2 mb-3">
    <div class="col-sm-6">
        <label class="form-label small">Jabatan/Instansi</label>
        <input type="text" name="jabatan" class="form-control" value="{{ $item?->jabatan }}" maxlength="255">
    </div>
    <div class="col-sm-6">
        <label class="form-label small">Alamat</label>
        <input type="text" name="alamat" class="form-control" value="{{ $item?->alamat }}" maxlength="255">
    </div>
</div>
<div class="mb-0">
    <label class="form-label small">Keperluan</label>
    <input type="text" name="keperluan" class="form-control" value="{{ $item?->keperluan }}" required maxlength="255">
</div>
