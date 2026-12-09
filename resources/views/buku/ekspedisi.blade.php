@extends('layouts.lembar-cetak')

@section('judul', 'Buku Ekspedisi BPD')
@section('tahun-judul', 'Tahun '.$tahun)
@section('penyaring') @include('buku._penyaring-tahun') @endsection

@section('isi')
<table class="tabel-buku">
    <thead>
        <tr>
            <th style="width:2.5rem">No</th>
            <th style="width:7rem">Tanggal Pengiriman</th>
            <th style="width:14rem">Tanggal dan Nomor Surat</th>
            <th>Perihal</th>
            <th style="width:8rem">Ket.</th>
        </tr>
        <tr class="nomor-kolom">@foreach (range(1, 5) as $n)<td>{{ $n }}</td>@endforeach</tr>
    </thead>
    <tbody>
        @forelse ($surat as $i => $s)
            <tr>
                <td class="tengah">{{ $i + 1 }}.</td>
                <td>{{ $s->tanggalAgenda()->format('d-m-Y') }}</td>
                <td>{{ $s->tanggal_surat->format('d-m-Y') }} / {{ $s->nomor_surat }}</td>
                <td>{{ $s->perihal }}@if ($s->asal_tujuan) <span style="opacity:.75">— kepada {{ $s->asal_tujuan }}</span>@endif</td>
                <td>{{ $s->keterangan }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="tengah kosong-isi">Belum ada surat keluar pada tahun {{ $tahun }}.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection

@section('catatan', 'Diambil dari surat keluar pada Arsip Surat.')
