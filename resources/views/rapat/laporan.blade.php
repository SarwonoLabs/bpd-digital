<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Kegiatan — {{ $rapat->judul }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <style nonce="{{ csp_nonce() }}">
        body { background: #e5e7eb; }
        .lembar-laporan { max-width: 820px; margin: 1.5rem auto; background: #fff; padding: 2.4rem 3rem; box-shadow: 0 4px 16px rgba(0,0,0,.12); font-family: "Times New Roman", Times, serif; color: #000; font-size: .95rem; }
        .lembar-laporan h1 { text-align: center; font-size: 1.2rem; font-weight: 700; text-transform: uppercase; margin: 0; line-height: 1.4; }
        .lembar-laporan .sub { text-align: center; font-size: .85rem; margin: .3rem 0 1.3rem; }
        .lembar-laporan h2 { font-size: 1rem; font-weight: 700; margin: 1.3rem 0 .5rem; text-transform: uppercase; }
        .info td { padding: .08rem .5rem .08rem 0; vertical-align: top; }
        .info td:first-child { white-space: nowrap; padding-right: 1.2rem; }
        .tabel-laporan { width: 100%; border-collapse: collapse; font-size: .85rem; }
        .tabel-laporan th, .tabel-laporan td { border: 1.2px solid #000; padding: .25rem .45rem; }
        .tabel-laporan th { text-align: center; }
        .tabel-laporan td.tengah { text-align: center; }
        .teks-panjang { white-space: pre-line; margin: 0; }
        .galeri { display: grid; grid-template-columns: repeat(2, 1fr); gap: .7rem; }
        .galeri figure { margin: 0; break-inside: avoid; }
        .galeri img { width: 100%; aspect-ratio: 4/3; object-fit: cover; border: 1px solid #000; }
        .galeri figcaption { font-size: .8rem; text-align: center; margin-top: .2rem; min-height: 1.1rem; }
        .toolbar-cetak { max-width: 820px; margin: 1rem auto 0; display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: .5rem; }

        @page { size: A4 portrait; margin: 15mm; }
        @media print {
            body { background: #fff; }
            .toolbar-cetak { display: none; }
            .lembar-laporan { box-shadow: none; margin: 0; max-width: none; padding: 0; }
            .tabel-laporan tr { break-inside: avoid; }
        }
    </style>
</head>
<body>
    @php
        $mulai = \Illuminate\Support\Carbon::parse($rapat->waktu_mulai)->format('H.i');
        $selesai = $rapat->waktu_selesai ? \Illuminate\Support\Carbon::parse($rapat->waktu_selesai)->format('H.i') : null;
        $hadir = $rapat->peserta->where('hadir', true);
        $daftar = $hadir->isNotEmpty() ? $hadir : $rapat->peserta;
    @endphp

    <div class="toolbar-cetak">
        <button type="button" class="btn btn-primary btn-sm" data-cetak><i class="bi bi-printer me-1"></i>Cetak / Simpan sebagai PDF</button>
        <a href="{{ route('rapat.show', $rapat) }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        <x-kontrol-kop-surat />
        <x-kontrol-pengesahan />
    </div>

    <div class="lembar-laporan">
        <x-kop-surat />

        <h1>Laporan Kegiatan<br>Badan Permusyawaratan Desa (BPD)</h1>
        <div class="sub">Desa {{ setting('identitas.nama_desa') }}, Kecamatan {{ setting('identitas.kecamatan') }}, Kabupaten {{ setting('identitas.kabupaten') }}</div>

        <table class="info">
            <tr><td>Kegiatan</td><td>: {{ $rapat->judul }}</td></tr>
            <tr><td>Jenis</td><td>: {{ $rapat->labelJenis() }}</td></tr>
            @if ($rapat->penyelenggara)
                <tr><td>Penyelenggara</td><td>: {{ $rapat->penyelenggara }}</td></tr>
            @endif
            <tr><td>Hari / Tanggal</td><td>: {{ $rapat->tanggal->translatedFormat('l, d F Y') }}</td></tr>
            <tr><td>Waktu</td><td>: {{ $mulai }} {{ $selesai ? 's.d. '.$selesai : 'sampai selesai' }} WIB</td></tr>
            <tr><td>Tempat</td><td>: {{ $rapat->lokasi }}</td></tr>
            @foreach ($rapat->surat as $s)
                <tr><td>{{ $loop->first ? 'Surat terkait' : '' }}</td><td>: {{ $s->nomor_surat }} — {{ $s->perihal }}</td></tr>
            @endforeach
        </table>

        <h2>A. Agenda / Pokok Kegiatan</h2>
        <p class="teks-panjang">{{ $rapat->agenda }}</p>

        <h2>B. Peserta yang {{ $hadir->isNotEmpty() ? 'Hadir' : 'Diundang' }}</h2>
        @if ($daftar->isEmpty())
            <p>Belum ada peserta tercatat.</p>
        @else
            <table class="tabel-laporan">
                <thead><tr><th style="width:2.5rem">No</th><th>Nama</th><th>Jabatan / Instansi</th></tr></thead>
                <tbody>
                    @foreach ($daftar->values() as $i => $p)
                        <tr><td class="tengah">{{ $i + 1 }}.</td><td>{{ $p->namaTampil() }}</td><td>{{ $p->user?->jabatan ?: $p->keteranganTampil() }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <h2>C. Uraian / Notulen</h2>
        @if (filled($rapat->notulen))
            <p class="teks-panjang">{{ $rapat->notulen }}</p>
        @else
            <p>Notulen belum diisi.</p>
        @endif

        @if ($rapat->keputusan->isNotEmpty())
            <h2>D. Keputusan / Kesepakatan</h2>
            <ol class="mb-0">
                @foreach ($rapat->keputusan as $k)<li>{{ $k->isi }}</li>@endforeach
            </ol>
        @endif

        @if ($rapat->tindakLanjut->isNotEmpty())
            <h2>E. Tindak Lanjut</h2>
            <table class="tabel-laporan">
                <thead><tr><th style="width:2.5rem">No</th><th>Kegiatan</th><th>Penanggung Jawab</th><th style="width:6.5rem">Tenggat</th><th style="width:5.5rem">Status</th></tr></thead>
                <tbody>
                    @foreach ($rapat->tindakLanjut as $i => $t)
                        <tr><td class="tengah">{{ $i + 1 }}.</td><td>{{ $t->deskripsi }}</td><td>{{ $t->namaPenanggungJawab() }}</td><td>{{ $t->tenggat?->format('d-m-Y') }}</td><td>{{ $t->labelStatus() }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if ($rapat->dokumentasi->isNotEmpty())
            <h2>F. Dokumentasi</h2>
            <div class="galeri">
                @foreach ($rapat->dokumentasi as $foto)
                    <figure>
                        <img src="{{ route('rapat.dokumentasi.foto', [$rapat, $foto]) }}" alt="{{ $foto->keterangan ?: 'Dokumentasi' }}">
                        <figcaption>{{ $foto->keterangan }}</figcaption>
                    </figure>
                @endforeach
            </div>
        @endif

        <x-blok-pengesahan />
    </div>
</body>
</html>
