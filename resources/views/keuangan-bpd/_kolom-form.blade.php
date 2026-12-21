@php($item = $item ?? null)

<div class="mb-3">
    <label class="form-label small">Tanggal</label>
    <input type="date" name="tanggal" class="form-control" value="{{ $item?->tanggal?->format('Y-m-d') }}" required>
</div>
<div class="mb-3">
    <label class="form-label small">Uraian</label>
    <input type="text" name="uraian" class="form-control" value="{{ $item?->uraian }}" required maxlength="255">
</div>
<div class="row g-2 mb-0">
    <div class="col-sm-6">
        <label class="form-label small">Jenis</label>
        <select name="jenis" class="form-select" required>
            @foreach ($jenisList ?? \App\Models\KeuanganBpd::JENIS as $kunci => $label)
                <option value="{{ $kunci }}" @selected($item?->jenis === $kunci)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-6">
        <label class="form-label small">Jumlah (Rp)</label>
        <input type="number" name="jumlah" class="form-control" value="{{ $item?->jumlah }}" required min="0" step="1">
    </div>
</div>
