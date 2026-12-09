@extends('layouts.lembar-cetak')

@section('judul', $rekap ? 'Data Anggota BPD' : 'Buku Anggota BPD')
@section('tahun-judul', 'Periode '.$periode->nama)
@section('penyaring')
    <form method="GET" class="d-flex align-items-center gap-2 ms-2 flex-wrap">
        <select name="format" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
            <option value="buku" @selected(! $rekap)>Format Buku Anggota</option>
            <option value="rekap" @selected($rekap)>Format Rekap (NIK, KK, HP, tunjangan)</option>
        </select>
        @if ($semuaPeriode->count() > 1)
            <select name="periode" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
                @foreach ($semuaPeriode as $p)
                    <option value="{{ $p->id }}" @selected($p->id === $periode->id)>Periode {{ $p->nama }}{{ $p->aktif ? ' (berjalan)' : '' }}</option>
                @endforeach
            </select>
        @endif
    </form>
@endsection

@section('isi')
@php
    $tgl = fn ($d) => $d?->format('d-m-Y');
    $rupiah = fn ($n) => $n === null ? '' : number_format($n, 0, ',', '.');
@endphp
@if (! $rekap)
<table class="tabel-buku">
    <thead>
        <tr>
            <th rowspan="2" style="width:2.2rem">No</th>
            <th rowspan="2">Nama Lengkap</th>
            <th rowspan="2" style="width:2.5rem">L/P</th>
            <th colspan="2">Tempat dan Tanggal Lahir</th>
            <th rowspan="2">Agama</th>
            <th rowspan="2">Jabatan</th>
            <th rowspan="2">Pendidikan Terakhir</th>
            <th colspan="2">Keputusan Pengangkatan</th>
            <th colspan="2">Keputusan Pemberhentian</th>
            <th rowspan="2">Ket.</th>
        </tr>
        <tr>
            <th>Tempat</th><th style="width:5.2rem">Tanggal</th>
            <th style="width:5.2rem">Tanggal</th><th>Nomor</th>
            <th>Nomor</th><th style="width:5.2rem">Tanggal</th>
        </tr>
        <tr class="nomor-kolom">@foreach (range(1, 13) as $n)<td>{{ $n }}</td>@endforeach</tr>
    </thead>
    <tbody>
        @forelse ($anggota as $i => $a)
            <tr>
                <td class="tengah">{{ $i + 1 }}</td>
                <td>{{ $a->nama }}</td>
                <td class="tengah">{{ $a->jenis_kelamin }}</td>
                <td>{{ $a->tempat_lahir }}</td>
                <td>{{ $tgl($a->tanggal_lahir) }}</td>
                <td>{{ $a->agama }}</td>
                <td>{{ $a->jabatan }}</td>
                <td>{{ $a->pendidikan }}</td>
                <td>{{ $tgl($a->sk_pengangkatan_tanggal) }}</td>
                <td>{{ $a->sk_pengangkatan_nomor }}</td>
                <td>{{ $a->sk_pemberhentian_nomor }}</td>
                <td>{{ $tgl($a->sk_pemberhentian_tanggal) }}</td>
                <td>{{ $a->keterangan }}</td>
            </tr>
        @empty
            <tr><td colspan="13" class="tengah kosong-isi">Belum ada anggota pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>
@else
<table class="tabel-buku kecil">
    <thead>
        <tr>
            <th rowspan="2">No</th>
            <th rowspan="2">Nama Lengkap</th>
            <th rowspan="2">Jabatan</th>
            <th rowspan="2">Tunjangan</th>
            <th rowspan="2">No. KK</th>
            <th rowspan="2">NIK</th>
            <th rowspan="2">Tempat Lahir</th>
            <th colspan="3">Tgl Lahir</th>
            <th colspan="2">Jenis Kelamin</th>
            <th rowspan="2">Jml Anak</th>
            <th rowspan="2">Pendidikan</th>
            <th rowspan="2">Pekerjaan</th>
            <th rowspan="2">Nomor HP</th>
            <th rowspan="2">Alamat</th>
            <th colspan="2">SK Penetapan</th>
            <th colspan="2">SK Perpanjangan</th>
        </tr>
        <tr>
            <th>Tgl</th><th>Bln</th><th>Thn</th>
            <th>Lk</th><th>Pr</th>
            <th>Nomor</th><th>Tanggal</th>
            <th>Nomor</th><th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($anggota as $i => $a)
            <tr>
                <td class="tengah">{{ $i + 1 }}</td>
                <td>{{ $a->nama }}</td>
                <td>{{ $a->jabatan }}</td>
                <td style="text-align:right">{{ $rupiah($a->tunjangan) }}</td>
                <td>{{ $a->no_kk }}</td>
                <td>{{ $a->nik }}</td>
                <td>{{ $a->tempat_lahir }}</td>
                <td class="tengah">{{ $a->tanggal_lahir?->format('d') }}</td>
                <td>{{ $a->tanggal_lahir ? mb_strtoupper($a->tanggal_lahir->translatedFormat('F')) : '' }}</td>
                <td class="tengah">{{ $a->tanggal_lahir?->format('Y') }}</td>
                <td class="tengah">{{ $a->jenis_kelamin === 'L' ? '✓' : '' }}</td>
                <td class="tengah">{{ $a->jenis_kelamin === 'P' ? '✓' : '' }}</td>
                <td class="tengah">{{ $a->jumlah_anak }}</td>
                <td>{{ $a->pendidikan }}</td>
                <td>{{ $a->pekerjaan }}</td>
                <td>{{ $a->no_hp }}</td>
                <td>{{ collect([$a->dusun, $a->alamat])->filter()->implode(', ') }}</td>
                <td>{{ $a->sk_pengangkatan_nomor }}</td>
                <td>{{ $tgl($a->sk_pengangkatan_tanggal) }}</td>
                <td>{{ $a->sk_perpanjangan_nomor }}</td>
                <td>{{ $tgl($a->sk_perpanjangan_tanggal) }}</td>
            </tr>
        @empty
            <tr><td colspan="21" class="tengah kosong-isi">Belum ada anggota pada periode ini.</td></tr>
        @endforelse
    </tbody>
</table>
@endif
@endsection

@section('catatan', 'Dokumen ini memuat data pribadi (NIK, No. KK, alamat, nomor HP) — hanya untuk keperluan kelembagaan, jangan dipublikasikan. Data diisi di Struktur Organisasi → ikon biodata pada tiap anggota.')
