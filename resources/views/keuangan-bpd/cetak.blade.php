@extends('layouts.lembar-cetak')

@section('judul', 'Buku Laporan Keuangan BPD')
@section('tahun-judul', 'Tahun '.$tahun)
@section('kembali', route('keuangan-bpd.index', ['tahun' => $tahun]))
@section('penyaring') @include('buku._penyaring-tahun') @endsection

@section('isi')
<table class="tabel-buku">
    <thead>
        <tr>
            <th rowspan="2" style="width:2.5rem">No</th>
            <th rowspan="2" style="width:6rem">Tanggal</th>
            <th rowspan="2">Uraian</th>
            <th rowspan="2" style="width:7rem">Jenis</th>
            <th rowspan="2" style="width:9rem">Jumlah (Rp)</th>
        </tr>
        <tr class="nomor-kolom">@foreach (range(1, 5) as $n)<td>{{ $n }}</td>@endforeach</tr>
    </thead>
    <tbody>
        @forelse ($catatan as $i => $item)
            <tr>
                <td class="tengah">{{ $i + 1 }}.</td>
                <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                <td>{{ $item->uraian }}</td>
                <td class="tengah">{{ $item->labelJenis() }}</td>
                <td class="tengah">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="tengah kosong-isi">Belum ada catatan keuangan pada tahun {{ $tahun }}.</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr class="fw-bold">
            <td colspan="4" class="tengah">Total Penerimaan</td>
            <td class="tengah">{{ number_format($totalMasuk, 0, ',', '.') }}</td>
        </tr>
        <tr class="fw-bold">
            <td colspan="4" class="tengah">Total Pengeluaran</td>
            <td class="tengah">{{ number_format($totalKeluar, 0, ',', '.') }}</td>
        </tr>
    </tfoot>
</table>
@endsection

@section('catatan', 'Catatan kas operasional BPD sendiri — bukan monitoring APBDes desa.')
