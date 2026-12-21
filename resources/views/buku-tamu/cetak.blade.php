@extends('layouts.lembar-cetak')

@section('judul', 'Buku Tamu BPD')
@section('tahun-judul', 'Tahun '.$tahun)
@section('kembali', route('buku-tamu.index', ['tahun' => $tahun]))
@section('penyaring') @include('buku._penyaring-tahun') @endsection

@section('isi')
<table class="tabel-buku">
    <thead>
        <tr>
            <th rowspan="2" style="width:2.5rem">No</th>
            <th rowspan="2" style="width:6rem">Tanggal</th>
            <th rowspan="2">Nama</th>
            <th rowspan="2">Jabatan/Instansi</th>
            <th rowspan="2">Alamat</th>
            <th rowspan="2">Keperluan</th>
            <th rowspan="2" style="width:7rem">Tanda Tangan</th>
        </tr>
        <tr class="nomor-kolom">@foreach (range(1, 7) as $n)<td>{{ $n }}</td>@endforeach</tr>
    </thead>
    <tbody>
        @forelse ($tamu as $i => $item)
            <tr>
                <td class="tengah">{{ $i + 1 }}.</td>
                <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->jabatan }}</td>
                <td>{{ $item->alamat }}</td>
                <td>{{ $item->keperluan }}</td>
                <td class="kosong-isi"></td>
            </tr>
        @empty
            <tr><td colspan="7" class="tengah kosong-isi">Belum ada tamu tercatat pada tahun {{ $tahun }}.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection

@section('catatan', 'Kolom tanda tangan diisi langsung oleh tamu saat kunjungan (dicetak kosong).')
