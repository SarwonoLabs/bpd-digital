<form method="GET" class="d-flex align-items-center gap-2 ms-2">
    <label class="small text-muted mb-0" for="tahun">Tahun</label>
    <select name="tahun" id="tahun" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
        @foreach ($tahunTersedia as $t)
            <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
        @endforeach
    </select>
</form>
