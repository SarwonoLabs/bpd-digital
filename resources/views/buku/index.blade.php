@extends('layouts.app')

@section('title', 'Buku Administrasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Buku Administrasi BPD</h1>
        <p class="text-muted small mb-0">Buku administrasi BPD siap cetak. Isinya diambil otomatis dari data yang sudah dicatat — tidak perlu mengetik ulang.</p>
    </div>
    <form method="GET" class="d-flex align-items-center gap-2">
        <label class="small text-muted mb-0" for="tahun">Tahun</label>
        <select name="tahun" id="tahun" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
            @foreach ($tahunTersedia as $t)
                <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
            @endforeach
        </select>
    </form>
</div>

@php
    $buku = [
        ['no' => 1, 'judul' => 'Data Anggota BPD', 'ikon' => 'bi-people', 'rute' => route('buku.anggota'), 'jumlah' => $jumlah['anggota'].' anggota (periode berjalan)',
         'isi' => 'Biodata, jabatan, SK pengangkatan/pemberhentian. Ada format Buku Anggota dan format Rekap (NIK, KK, HP, tunjangan).', 'terbatas' => true, 'sumber' => 'Struktur Organisasi'],
        ['no' => 2, 'judul' => 'Data Keputusan BPD', 'ikon' => 'bi-journal-check', 'rute' => route('buku.keputusan', ['tahun' => $tahun]), 'jumlah' => $jumlah['keputusan'].' keputusan',
         'isi' => 'Perdes, Keputusan BPD, dan tata tertib: tanggal, nomor, tentang, uraian.', 'sumber' => 'Register Produk Hukum'],
        ['no' => 3, 'judul' => 'Data Kegiatan BPD', 'ikon' => 'bi-calendar-event', 'rute' => route('buku.kegiatan', ['tahun' => $tahun]), 'jumlah' => $jumlah['kegiatan'].' kegiatan',
         'isi' => 'Rapat, musyawarah, kegiatan yang dilaksanakan Pemdes/instansi lain, dan pengawasan pembangunan.', 'sumber' => 'Daftar Rapat & Pengawasan'],
        ['no' => 4, 'judul' => 'Data Agenda BPD', 'ikon' => 'bi-envelope-paper', 'rute' => route('buku.agenda', ['tahun' => $tahun]), 'jumlah' => $jumlah['agenda'].' surat',
         'isi' => 'Surat masuk dan surat keluar berurutan menurut tanggal.', 'sumber' => 'Arsip Surat'],
        ['no' => 5, 'judul' => 'Ekspedisi BPD', 'ikon' => 'bi-send', 'rute' => route('buku.ekspedisi', ['tahun' => $tahun]), 'jumlah' => $jumlah['ekspedisi'].' surat keluar',
         'isi' => 'Pengiriman surat keluar: tanggal kirim, nomor, perihal.', 'sumber' => 'Arsip Surat'],
        ['no' => 6, 'judul' => 'Keputusan Musyawarah Desa', 'ikon' => 'bi-people-fill', 'rute' => route('buku.musdes', ['tahun' => $tahun]), 'jumlah' => $jumlah['musdes'].' Musdes',
         'isi' => 'Hasil Musyawarah Desa kategori strategis: hari/tanggal, tentang, pokok keputusan.', 'sumber' => 'Daftar Rapat (Musyawarah Desa)'],
        ['no' => 7, 'judul' => 'Keputusan Musrenbangdes', 'ikon' => 'bi-signpost-split', 'rute' => route('buku.musrenbang', ['tahun' => $tahun]), 'jumlah' => $jumlah['musrenbang'].' Musrenbangdes',
         'isi' => 'Hasil Musyawarah Perencanaan Pembangunan Desa: pokok usulan/kegiatan dan materi yang ditetapkan.', 'sumber' => 'Daftar Rapat (Musyawarah Desa)'],
        ['no' => 8, 'judul' => 'Register Pengawasan & Tindak Lanjut', 'ikon' => 'bi-eye', 'rute' => route('buku.pengawasan', ['tahun' => $tahun]), 'jumlah' => $jumlah['pengawasan'].' temuan',
         'isi' => 'Temuan pengawasan pembangunan desa beserta rekomendasi dan riwayat tindak lanjutnya.', 'sumber' => 'Pengawasan Pembangunan'],
    ];
@endphp

<div class="row g-3">
    @foreach ($buku as $b)
        @continue(($b['terbatas'] ?? false) && ! $bolehAnggota)
        <div class="col-md-6 col-xl-4">
            <div class="stat-card h-100 d-flex flex-column">
                <div class="d-flex align-items-start gap-3 mb-2">
                    <span class="fs-3 text-primary"><i class="bi {{ $b['ikon'] }}"></i></span>
                    <div>
                        <h2 class="h6 fw-bold mb-0">{{ $b['no'] }}. {{ $b['judul'] }}</h2>
                        <div class="small text-muted">{{ $b['jumlah'] }}</div>
                    </div>
                </div>
                <p class="small text-muted flex-grow-1">{{ $b['isi'] }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted">Sumber: {{ $b['sumber'] }}</span>
                    <a href="{{ $b['rute'] }}" target="_blank" rel="noopener" class="btn btn-sm btn-primary"><i class="bi bi-printer me-1"></i>Buka &amp; Cetak</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="stat-card mt-4">
    <h2 class="h6 fw-bold mb-2">Cara mengisi</h2>
    <ul class="small text-muted mb-0">
        <li><strong>Agenda &amp; Ekspedisi</strong>: catat surat di <a href="{{ route('surat.index') }}">Arsip Surat</a>, lampirkan scan-nya.</li>
        <li><strong>Keputusan</strong>: catat di <a href="{{ route('administrasi.index') }}">Register Produk Hukum</a>.</li>
        <li><strong>Kegiatan</strong>: buat di <a href="{{ route('rapat.index') }}">Daftar Rapat</a>. Pilih jenis "Kegiatan Pihak Lain" bila BPD hanya diundang.</li>
        <li><strong>Anggota</strong>: lengkapi biodata di <a href="{{ route('struktur-organisasi.index') }}">Struktur Organisasi</a>.</li>
    </ul>
</div>
@endsection
