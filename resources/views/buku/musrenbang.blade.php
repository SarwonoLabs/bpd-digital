@extends('layouts.lembar-cetak')

@section('judul', 'Buku Keputusan Musyawarah Perencanaan Pembangunan Desa')
@section('tahun-judul', 'Tahun '.$tahun)
@section('penyaring') @include('buku._penyaring-tahun') @endsection

@section('isi')
<table class="tabel-buku">
    <thead>
        <tr>
            <th rowspan="2" style="width:2.5rem">No</th>
            <th rowspan="2" style="width:6rem">Hari/Tanggal</th>
            <th rowspan="2">Pokok Usulan/Kegiatan</th>
            <th rowspan="2">Materi Ditetapkan</th>
            <th rowspan="2" style="width:8rem">Ket.</th>
        </tr>
        <tr class="nomor-kolom">@foreach (range(1, 5) as $n)<td>{{ $n }}</td>@endforeach</tr>
    </thead>
    <tbody>
        @forelse ($rapat as $i => $r)
            <tr>
                <td class="tengah">{{ $i + 1 }}.</td>
                <td>{{ $r->tanggal?->translatedFormat('l, d-m-Y') }}</td>
                <td>{{ $r->judul }}</td>
                <td>
                    @forelse ($r->keputusan as $k)
                        {{ $k->isi }}@if (! $loop->last)<br>@endif
                    @empty
                        —
                    @endforelse
                </td>
                <td>{{ $r->lokasi }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="tengah kosong-isi">Belum ada Musrenbangdes tercatat pada tahun {{ $tahun }}.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection

@section('catatan', 'Diambil dari Rapat berjenis Musyawarah Desa dengan kategori Musrenbangdes. Lihat Buku Keputusan Musdes untuk kategori strategis.')
