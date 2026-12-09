@extends('layouts.lembar-cetak')

@section('judul', 'Buku Agenda BPD')
@section('tahun-judul', 'Tahun '.$tahun)
@section('penyaring') @include('buku._penyaring-tahun') @endsection

@section('isi')
<table class="tabel-buku">
    <thead>
        <tr>
            <th rowspan="3" style="width:2.5rem">No</th>
            <th rowspan="3" style="width:5.5rem">Tanggal<br>Agenda</th>
            <th colspan="4">Surat Masuk</th>
            <th colspan="3">Surat Keluar</th>
            <th rowspan="3" style="width:7rem">Ket.</th>
        </tr>
        <tr>
            <th colspan="2">Surat</th>
            <th rowspan="2">Dari Siapa</th>
            <th rowspan="2">Isi Singkat</th>
            <th rowspan="2">Isi Singkat</th>
            <th rowspan="2" style="width:5.5rem">Tanggal Pengiriman</th>
            <th rowspan="2">Alamat</th>
        </tr>
        <tr><th>Nomor</th><th style="width:5.5rem">Tanggal</th></tr>
        <tr class="nomor-kolom">@foreach (range(1, 10) as $n)<td>{{ $n }}</td>@endforeach</tr>
    </thead>
    <tbody>
        @forelse ($surat as $i => $s)
            @php($masuk = $s->arah === 'masuk')
            <tr>
                <td class="tengah">{{ $i + 1 }}.</td>
                <td>{{ $s->tanggalAgenda()->format('d-m-Y') }}</td>
                <td>{{ $masuk ? $s->nomor_surat : '' }}</td>
                <td>{{ $masuk ? $s->tanggal_surat->format('d-m-Y') : '' }}</td>
                <td>{{ $masuk ? $s->asal_tujuan : '' }}</td>
                <td>{{ $masuk ? $s->ringkasan() : '' }}</td>
                <td>{{ $masuk ? '' : $s->ringkasan() }}</td>
                <td>{{ $masuk ? '' : $s->tanggalAgenda()->format('d-m-Y') }}</td>
                <td>{{ $masuk ? '' : ($s->alamat_tujuan ?: $s->asal_tujuan) }}</td>
                <td>{{ $s->keterangan }}</td>
            </tr>
        @empty
            <tr><td colspan="10" class="tengah kosong-isi">Belum ada surat tercatat pada tahun {{ $tahun }}.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection

@section('catatan', 'Diambil dari Arsip Surat (surat masuk dan surat keluar). Surat keluar juga tampil di Buku Ekspedisi.')
