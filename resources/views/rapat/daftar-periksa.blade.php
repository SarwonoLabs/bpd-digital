<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Periksa Dokumen — {{ $rapat->judul }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <style nonce="{{ csp_nonce() }}">
        body { background: #e5e7eb; }
        .lembar-cetak {
            max-width: 800px;
            margin: 2rem auto;
            background: #fff;
            padding: 2.4rem 3rem;
            box-shadow: 0 4px 16px rgba(0,0,0,.12);
            font-family: "Times New Roman", Times, serif;
            color: #111;
        }
        .judul-dokumen { text-align: center; margin-bottom: .5rem; }
        .judul-dokumen h2 { font-size: 1.1rem; font-weight: 700; text-decoration: underline; margin: 0; text-transform: uppercase; }
        .judul-dokumen p { font-size: .9rem; margin: .2rem 0 1.2rem; }
        .daftar-periksa { list-style: none; padding: 0; margin: 0; font-size: .98rem; }
        .daftar-periksa li { padding: .45rem 0; border-bottom: 1px dotted #999; display: flex; gap: .6rem; }
        .daftar-periksa .kotak { font-size: 1.1rem; line-height: 1.2; }
        .daftar-periksa .ket { font-size: .8rem; color: #555; display: block; }
        .toolbar-cetak { max-width: 800px; margin: 1rem auto 0; display: flex; justify-content: center; gap: .5rem; }

        @media print {
            body { background: #fff; }
            .toolbar-cetak { display: none; }
            .lembar-cetak { box-shadow: none; margin: 0; max-width: none; padding: 1.5rem; }
        }
    </style>
</head>
<body>
    @php
        $butir = [
            ['label' => 'Undangan/Surat pemberitahuan', 'ok' => $rapat->surat->isNotEmpty()],
            ['label' => 'Agenda musyawarah', 'ok' => filled($rapat->agenda)],
            ['label' => 'Bahan/materi pembahasan', 'ok' => $rapat->bahan->isNotEmpty()],
            ['label' => 'Daftar hadir', 'ok' => $rapat->peserta->isNotEmpty()],
            ['label' => 'Dokumentasi', 'ok' => $rapat->dokumentasi->isNotEmpty()],
            ['label' => 'Notulen/Risalah', 'ok' => filled($rapat->notulen)],
            ['label' => 'Berita Acara', 'ok' => filled($rapat->berita_acara_path), 'ket' => 'Laporan Kegiatan rapat ini berfungsi sebagai berita acara bila berkas terpisah belum diunggah.'],
            ['label' => 'Keputusan BPD (jika diperlukan)', 'ok' => $rapat->keputusan->isNotEmpty()],
            ['label' => 'Daftar tindak lanjut', 'ok' => $rapat->tindakLanjut->isNotEmpty()],
            ['label' => 'Arsip digital dan fisik', 'ok' => true, 'ket' => 'Tersimpan otomatis di sistem BPD Digital.'],
        ];
    @endphp

    <div class="lembar-cetak">
        <x-kop-surat />

        <div class="judul-dokumen">
            <h2>Daftar Periksa Dokumen Musyawarah BPD</h2>
            <p>{{ $rapat->judul }} — {{ $rapat->tanggal->translatedFormat('d F Y') }}</p>
        </div>

        <ul class="daftar-periksa">
            @foreach ($butir as $b)
                <li>
                    <span class="kotak">{{ $b['ok'] ? '☑' : '☐' }}</span>
                    <span>
                        {{ $b['label'] }}
                        @isset($b['ket'])<span class="ket">{{ $b['ket'] }}</span>@endisset
                    </span>
                </li>
            @endforeach
        </ul>

        <x-blok-pengesahan />
    </div>

    <div class="toolbar-cetak">
        <button type="button" class="btn btn-primary btn-sm" data-cetak>
            <i class="bi bi-printer me-1"></i>Cetak / Simpan sebagai PDF
        </button>
        <a href="{{ route('rapat.show', $rapat) }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        <x-kontrol-kop-surat />
        <x-kontrol-pengesahan />
    </div>
</body>
</html>
