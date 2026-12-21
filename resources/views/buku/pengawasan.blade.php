@extends('layouts.lembar-cetak')

@section('judul', 'Register Pengawasan dan Tindak Lanjut')
@section('tahun-judul', 'Tahun '.$tahun)
@section('penyaring') @include('buku._penyaring-tahun') @endsection

@section('isi')
<table class="tabel-buku kecil">
    <thead>
        <tr>
            <th rowspan="2" style="width:2.5rem">No</th>
            <th rowspan="2" style="width:6rem">Tanggal</th>
            <th rowspan="2">Kegiatan yang Diawasi</th>
            <th rowspan="2">Temuan/Kendala</th>
            <th rowspan="2">Rekomendasi</th>
            <th rowspan="2" style="width:6rem">Status</th>
            <th rowspan="2">Tindak Lanjut Terakhir</th>
        </tr>
        <tr class="nomor-kolom">@foreach (range(1, 7) as $n)<td>{{ $n }}</td>@endforeach</tr>
    </thead>
    <tbody>
        @forelse ($temuan as $i => $t)
            <tr>
                <td class="tengah">{{ $i + 1 }}.</td>
                <td>{{ $t->created_at?->format('d-m-Y') }}</td>
                <td>{{ $t->kegiatan?->judul }}</td>
                <td>{{ $t->deskripsi }}@if ($t->kendala) <br><em>Kendala: {{ $t->kendala }}</em>@endif</td>
                <td>{{ $t->rekomendasi }}</td>
                <td class="tengah">{{ $t->labelStatus() }}</td>
                <td>
                    @php($terakhir = $t->riwayat->last())
                    @if ($terakhir)
                        {{ $terakhir->created_at?->format('d-m-Y') }} — {{ $terakhir->catatan }}
                    @else
                        —
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="tengah kosong-isi">Belum ada temuan pengawasan tercatat pada tahun {{ $tahun }}.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection

@section('catatan', 'Diambil dari Register Temuan Pengawasan Pembangunan Desa beserta riwayat tindak lanjutnya.')
