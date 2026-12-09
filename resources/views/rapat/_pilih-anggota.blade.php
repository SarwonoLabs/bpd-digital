@props(['anggotaBagan', 'id' => 'anggota'])

{{-- Anggota BPD menurut Struktur Organisasi periode berjalan, dengan centang per orang atau "Pilih semua". --}}
<div class="mb-3">
    <div class="d-flex justify-content-between align-items-center mb-1">
        <label class="form-label small mb-0">Undang Anggota BPD <span class="text-muted">(dari Struktur Organisasi)</span></label>
        @if ($anggotaBagan->isNotEmpty())
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" id="semua-{{ $id }}" data-pilih-semua="#grup-{{ $id }}">
                <label class="form-check-label small fw-semibold" for="semua-{{ $id }}">Pilih semua</label>
            </div>
        @endif
    </div>

    @if ($anggotaBagan->isEmpty())
        <div class="border rounded-3 p-2 small text-muted">
            Struktur Organisasi belum diisi. Isi dulu di menu Struktur Organisasi, atau undang lewat akun staf di bawah.
        </div>
    @else
        <div id="grup-{{ $id }}" class="border rounded-3 p-2" style="max-height:15rem;overflow-y:auto;">
            @foreach ($anggotaBagan as $kotak)
                <div class="form-check py-1">
                    <input class="form-check-input" type="checkbox" name="struktur_ids[]" value="{{ $kotak->id }}" id="{{ $id }}-{{ $kotak->id }}">
                    <label class="form-check-label small" for="{{ $id }}-{{ $kotak->id }}">
                        <span class="fw-semibold">{{ $kotak->nama }}</span>
                        <span class="text-muted">— {{ $kotak->jabatan }}</span>
                    </label>
                </div>
            @endforeach
        </div>
    @endif
</div>
