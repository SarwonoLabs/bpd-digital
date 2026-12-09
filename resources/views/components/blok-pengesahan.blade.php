@props(['periode' => null])
@php
    $p = \App\Support\Penandatangan::untuk($periode);
    $adaStempel = \App\Support\Penandatangan::adaStempel();
    $tampilStempel = \App\Support\Penandatangan::bawaan();
@endphp
{{-- Kolom pengesahan di lembar cetak. Tampil/tidaknya diatur kotak centang pada toolbar (data-alih-tampil). --}}
<style nonce="{{ csp_nonce() }}">
    .blok-pengesahan { margin-top: 1.6rem; display: flex; justify-content: flex-end; font-size: .85rem; break-inside: avoid; }
    .blok-pengesahan.d-none { display: none !important; }
    .blok-pengesahan-isi { min-width: 15rem; text-align: center; }
    .blok-pengesahan .ruang-ttd { position: relative; height: 5.6rem; }
    .blok-pengesahan .ruang-ttd img { position: absolute; left: 50%; top: 50%; transform: translate(-62%, -50%); max-width: none; opacity: .92; mix-blend-mode: multiply; }
    .blok-pengesahan .ruang-ttd img.d-none { display: none !important; }
</style>
<div id="blokPengesahan" class="blok-pengesahan {{ $tampilStempel ? '' : 'd-none' }}">
    <div class="blok-pengesahan-isi">
        <div>{{ $p['tempat_tanggal'] }}</div>
        <div class="fw-bold">{{ $p['jabatan'] }}</div>
        <div class="ruang-ttd">
            @if ($adaStempel)
                <img id="gambarStempel" src="{{ route('stempel.gambar') }}" alt="Stempel BPD" class="{{ $tampilStempel ? '' : 'd-none' }}" style="width: {{ \App\Support\Penandatangan::ukuran() }}px">
            @endif
        </div>
        <div class="fw-bold text-decoration-underline">{{ $p['nama'] }}</div>
    </div>
</div>
