<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $produkHukum->judul }} — Cetak</title>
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
        .kop-surat { text-align: center; border-bottom: 3px double #111; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        .kop-surat h1 { font-size: 1.1rem; font-weight: 700; margin: 0; text-transform: uppercase; }
        .kop-surat p { font-size: .85rem; margin: 0; }
        .judul-dokumen { text-align: center; margin-bottom: 1.5rem; }
        .judul-dokumen h2 { font-size: 1rem; font-weight: 700; text-decoration: underline; margin-bottom: .25rem; text-transform: uppercase; }
        .isi-dokumen { font-size: .95rem; line-height: 1.7; white-space: pre-line; min-height: 150px; }
        .blok-tanda-tangan { margin-top: 3rem; display: flex; justify-content: flex-end; }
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
        <div class="kop-surat">
            <h1>Badan Permusyawaratan Desa {{ setting('identitas.nama_desa') }}</h1>
            <p>Kecamatan {{ setting('identitas.kecamatan') }}, Kabupaten {{ setting('identitas.kabupaten') }}</p>
            <p>{{ setting('identitas.alamat') }}</p>
        </div>

        <div class="judul-dokumen">
            <h2>{{ $produkHukum->labelJenis() }}@if ($produkHukum->nomor) NOMOR {{ $produkHukum->nomor }}@endif</h2>
            <p class="fw-bold">TENTANG</p>
            <p class="fw-bold text-uppercase">{{ $produkHukum->judul }}</p>
        </div>

        <div class="isi-dokumen">{{ $produkHukum->isi_ringkas ?: '(Isi ringkas belum diisi.)' }}</div>

        <div class="blok-tanda-tangan">
            <div class="kolom">
                <p class="mb-0">
                    Ditetapkan di {{ setting('identitas.nama_desa') }}<br>
                    pada tanggal {{ ($produkHukum->tanggal_penetapan ?? now())->translatedFormat('d F Y') }}
                </p>
                <p class="fw-bold mt-3 mb-0">KETUA BPD {{ \Illuminate\Support\Str::upper(setting('identitas.nama_desa')) }}</p>
                <div class="ruang-ttd"></div>
                <p class="fw-bold text-decoration-underline mb-0">( ___________________________ )</p>
            </div>
        </div>
    </div>

    <div class="toolbar-cetak">
        <button type="button" class="btn btn-primary btn-sm" data-cetak>
            <i class="bi bi-printer me-1"></i>Cetak / Simpan sebagai PDF
        </button>
        <a href="{{ route('administrasi.produk-hukum.show', $produkHukum) }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</body>
</html>
