@php($item = $item ?? null)

<div class="mb-3">
    <label class="form-label small">Nama Barang</label>
    <input type="text" name="nama_barang" class="form-control" value="{{ $item?->nama_barang }}" required maxlength="255">
</div>
<div class="row g-2 mb-3">
    <div class="col-sm-6">
        <label class="form-label small">Asal</label>
        <select name="asal" class="form-select" required>
            @foreach ($asalList as $kunci => $label)
                <option value="{{ $kunci }}" @selected($item?->asal === $kunci)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-6">
        <label class="form-label small">Kondisi Awal</label>
        <select name="kondisi_awal" class="form-select" required>
            @foreach ($kondisiList as $kunci => $label)
                <option value="{{ $kunci }}" @selected($item?->kondisi_awal === $kunci)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
<p class="small text-muted mb-1">Diisi hanya jika barang sudah dihapus dari daftar inventaris:</p>
<div class="row g-2 mb-3">
    <div class="col-sm-4">
        <label class="form-label small">Cara Penghapusan</label>
        <select name="cara_penghapusan" class="form-select">
            <option value="">—</option>
            @foreach ($caraPenghapusanList as $kunci => $label)
                <option value="{{ $kunci }}" @selected($item?->cara_penghapusan === $kunci)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-4">
        <label class="form-label small">Tanggal Penghapusan</label>
        <input type="date" name="tanggal_penghapusan" class="form-control" value="{{ $item?->tanggal_penghapusan?->format('Y-m-d') }}">
    </div>
    <div class="col-sm-4">
        <label class="form-label small">Kondisi Akhir</label>
        <select name="kondisi_akhir" class="form-select">
            <option value="">—</option>
            @foreach ($kondisiList as $kunci => $label)
                <option value="{{ $kunci }}" @selected($item?->kondisi_akhir === $kunci)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="mb-0">
    <label class="form-label small">Keterangan</label>
    <input type="text" name="keterangan" class="form-control" value="{{ $item?->keterangan }}" maxlength="255">
</div>
