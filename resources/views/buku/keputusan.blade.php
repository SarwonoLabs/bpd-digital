@extends('layouts.lembar-cetak')

@section('judul', 'Buku Data Keputusan BPD')
@section('tahun-judul', 'Tahun '.$tahun)
@section('penyaring') @include('buku._penyaring-tahun') @endsection

@section('isi')
<table class="tabel-buku">
    <thead>
        <tr>
            <th rowspan="2" style="width:2.5rem">No</th>
            <th colspan="2">Tanggal dan Nomor</th>
            <th rowspan="2">Tentang</th>
            <th rowspan="2">Uraian Singkat</th>
            <th rowspan="2" style="width:8rem">Ket.</th>
        </tr>
        <tr><th style="width:6rem">Tanggal</th><th style="width:9rem">Nomor</th></tr>
        <tr class="nomor-kolom">@foreach (range(1, 6) as $n)<td>{{ $n }}</td>@endforeach</tr>
    </thead>
    <tbody>
        @forelse ($keputusan as $i => $k)
            <tr>
                <td class="tengah">{{ $i + 1 }}.</td>
                <td>{{ $k->tanggal_penetapan?->format('d-m-Y') }}</td>
                <td>{{ $k->nomor }}</td>
                <td>{{ $k->judul }} <span style="opacity:.7">({{ $k->labelJenis() }})</span></td>
                <td>{{ $k->isi_ringkas }}</td>
                <td>{{ $k->keterangan ?: ($k->status === 'berlaku' ? '' : $k->labelStatus()) }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="tengah kosong-isi">Belum ada keputusan tercatat pada tahun {{ $tahun }}.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection

@section('catatan', 'Diambil dari Register Produk Hukum (Perdes, Keputusan BPD, tata tertib). Rancangan peraturan tidak dimasukkan.')
