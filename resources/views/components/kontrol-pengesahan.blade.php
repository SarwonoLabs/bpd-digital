{{-- Kotak centang pada toolbar cetak: kolom pengesahan dan stempel. Perilaku di app.js (data-alih-tampil). --}}
@php($adaStempel = \App\Support\Penandatangan::adaStempel())
<div class="d-flex align-items-center gap-3 ms-2 small">
    <div class="form-check mb-0">
        <input class="form-check-input" type="checkbox" id="alihPengesahan" data-alih-tampil="#blokPengesahan" @checked(\App\Support\Penandatangan::bawaan())>
        <label class="form-check-label" for="alihPengesahan">Kolom pengesahan</label>
    </div>
    @if ($adaStempel)
        <div class="form-check mb-0">
            <input class="form-check-input" type="checkbox" id="alihStempel" data-alih-tampil="#gambarStempel" data-sertakan="#alihPengesahan" @checked(\App\Support\Penandatangan::bawaan())>
            <label class="form-check-label" for="alihStempel">Bubuhkan stempel</label>
        </div>
    @endif
</div>
