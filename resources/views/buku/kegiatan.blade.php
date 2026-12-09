@extends('layouts.lembar-cetak')

@section('judul', 'Buku Kegiatan BPD')
@section('tahun-judul', 'Tahun '.$tahun)
@section('penyaring') @include('buku._penyaring-tahun') @endsection

@section('isi')
<table class="tabel-buku">
    <thead>
        <tr>
            <th style="width:2.5rem">No</th>
            <th style="width:20%">Tentang</th>
            <th style="width:13%">Pelaksana</th>
            <th>Pokok-Pokok Kegiatan</th>
            <th style="width:11rem">Hari Kegiatan</th>
            <th style="width:16%">Ket.</th>
        </tr>
        <tr class="nomor-kolom">@foreach (range(1, 6) as $n)<td>{{ $n }}</td>@endforeach</tr>
    </thead>
    <tbody>
        @forelse ($kegiatan as $i => $k)
            <tr>
                <td class="tengah">{{ $i + 1 }}.</td>
                <td>{{ $k['tentang'] }}</td>
                <td>{{ $k['pelaksana'] }}</td>
                <td style="white-space: pre-line">{{ $k['pokok'] }}</td>
                <td>{{ $k['tanggal']->translatedFormat('l, d F Y') }}</td>
                <td>{{ $k['keterangan'] }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="tengah kosong-isi">Belum ada kegiatan tercatat pada tahun {{ $tahun }}.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection

@section('catatan', 'Diambil dari Daftar Rapat/Kegiatan (termasuk kegiatan yang dilaksanakan Pemdes atau instansi lain) dan Pengawasan Pembangunan.')
