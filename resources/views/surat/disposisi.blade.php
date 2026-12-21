<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lembar Disposisi — {{ $surat->perihal }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <style nonce="{{ csp_nonce() }}">
        body { background: #e5e7eb; }
        .lembar-cetak {
            max-width: 800px;
            margin: 2rem auto;
            background: #fff;
            padding: 3rem 3.5rem;
            box-shadow: 0 4px 16px rgba(0,0,0,.12);
            font-family: "Times New Roman", Times, serif;
            color: #111;
        }
        .judul-dokumen { text-align: center; margin-bottom: 1.5rem; }
        .judul-dokumen h2 { font-size: 1.15rem; font-weight: 700; text-decoration: underline; margin: 0; text-transform: uppercase; }
        .tabel-disposisi { width: 100%; font-size: .95rem; }
        .tabel-disposisi td { padding: .4rem 0; vertical-align: top; }
        .tabel-disposisi td:first-child { white-space: nowrap; width: 11rem; }
        .tabel-disposisi td:nth-child(2) { width: 1rem; }
        .kotak-sifat { margin-top: .2rem; }
        .kotak-sifat span { display: inline-block; margin-right: 1.5rem; }
        .isi-disposisi { border: 1px solid #000; min-height: 90px; padding: .6rem .8rem; margin-top: .3rem; white-space: pre-line; font-size: .95rem; }
        .blok-tanda-tangan { margin-top: 2.5rem; display: flex; justify-content: flex-end; }
        .blok-tanda-tangan .kolom { text-align: center; width: 260px; font-size: .9rem; }
        .ruang-ttd { height: 70px; }
        .toolbar-cetak { max-width: 800px; margin: 1rem auto 0; display: flex; justify-content: center; gap: .5rem; }

        @media print {
            body { background: #fff; }
            .toolbar-cetak { display: none; }
            .lembar-cetak { box-shadow: none; margin: 0; max-width: none; padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="lembar-cetak">
        <x-kop-surat />

        <div class="judul-dokumen">
            <h2>Lembar Disposisi Surat Masuk</h2>
        </div>

        <table class="tabel-disposisi">
            <tr><td>Surat dari</td><td>:</td><td>{{ $surat->asal_tujuan }}</td></tr>
            <tr><td>Nomor dan tanggal surat</td><td>:</td><td>{{ $surat->nomor_surat }} — {{ $surat->tanggal_surat->translatedFormat('d F Y') }}</td></tr>
            <tr><td>Kode klasifikasi</td><td>:</td><td>{{ $surat->kode_klasifikasi ?: '—' }}</td></tr>
            <tr><td>Perihal</td><td>:</td><td>{{ $surat->perihal }}</td></tr>
            <tr><td>Tanggal diterima</td><td>:</td><td>{{ $surat->tanggalAgenda()->translatedFormat('d F Y') }}</td></tr>
            <tr><td>Nomor agenda</td><td>:</td><td>{{ $surat->id }}</td></tr>
            <tr>
                <td>Sifat</td><td>:</td>
                <td class="kotak-sifat">
                    @foreach (\App\Models\Surat::SIFAT as $nilai => $label)
                        <span>{{ $surat->sifat === $nilai ? '☑' : '☐' }} {{ $label }}</span>
                    @endforeach
                </td>
            </tr>
        </table>

        <p class="mb-0 mt-3">Isi disposisi / instruksi</p>
        <div class="isi-disposisi">{{ $surat->disposisi ?: '—' }}</div>

        <table class="tabel-disposisi mt-3">
            <tr><td>Diteruskan kepada</td><td>:</td><td>{{ $surat->diteruskan_kepada ?: '—' }}</td></tr>
        </table>

        <div class="blok-tanda-tangan">
            <div class="kolom">
                <p class="mb-0">Paraf Ketua BPD dan tanggal</p>
                <div class="ruang-ttd"></div>
                <p class="fw-bold text-decoration-underline mb-0">( ___________________________ )</p>
            </div>
        </div>
    </div>

    <div class="toolbar-cetak">
        <button type="button" class="btn btn-primary btn-sm" data-cetak>
            <i class="bi bi-printer me-1"></i>Cetak / Simpan sebagai PDF
        </button>
        <a href="{{ route('surat.show', $surat) }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        <x-kontrol-kop-surat />
    </div>
</body>
</html>
