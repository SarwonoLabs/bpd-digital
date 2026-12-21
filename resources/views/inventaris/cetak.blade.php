@extends('layouts.lembar-cetak')

@section('judul', 'Buku Data Inventaris BPD')
@section('kembali', route('inventaris.index'))
@section('isi')
<table class="tabel-buku kecil">
    <thead>
        <tr>
            <th rowspan="2" style="width:2.5rem">No</th>
            <th rowspan="2">Nama Barang</th>
            <th rowspan="2" style="width:9rem">Asal</th>
            <th rowspan="2" style="width:6rem">Kondisi Awal</th>
            <th colspan="2">Penghapusan</th>
            <th rowspan="2" style="width:6rem">Kondisi Akhir</th>
            <th rowspan="2">Keterangan</th>
        </tr>
        <tr><th style="width:7rem">Cara</th><th style="width:6rem">Tanggal</th></tr>
        <tr class="nomor-kolom">@foreach (range(1, 8) as $n)<td>{{ $n }}</td>@endforeach</tr>
    </thead>
    <tbody>
        @forelse ($inventaris as $i => $item)
            <tr>
                <td class="tengah">{{ $i + 1 }}.</td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->labelAsal() }}</td>
                <td class="tengah">{{ $item->labelKondisiAwal() }}</td>
                <td class="tengah">{{ $item->cara_penghapusan ? $item->labelCaraPenghapusan() : '' }}</td>
                <td class="tengah">{{ $item->tanggal_penghapusan?->format('d-m-Y') }}</td>
                <td class="tengah">{{ $item->kondisi_akhir ? $item->labelKondisiAkhir() : '' }}</td>
                <td>{{ $item->keterangan }}</td>
            </tr>
        @empty
            <tr><td colspan="8" class="tengah kosong-isi">Belum ada data inventaris tercatat.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
