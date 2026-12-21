<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') — BPD Digital</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <style nonce="{{ csp_nonce() }}">
        body { background: #e5e7eb; }
        .lembar-buku {
            max-width: 1180px;
            margin: 1.5rem auto;
            background: #fff;
            padding: 2.2rem 2.5rem;
            box-shadow: 0 4px 16px rgba(0,0,0,.12);
            font-family: "Times New Roman", Times, serif;
            color: #000;
        }
        .lembar-buku h1 { text-align: center; font-size: 1.15rem; font-weight: 700; text-transform: uppercase; margin: 0; line-height: 1.35; }
        .lembar-buku .sub { text-align: center; font-size: .85rem; margin: .35rem 0 1.2rem; }
        .tabel-buku { width: 100%; border-collapse: collapse; font-size: .78rem; }
        .tabel-buku th, .tabel-buku td { border: 1.2px solid #000; padding: .3rem .4rem; vertical-align: top; }
        .tabel-buku th { text-align: center; font-weight: 700; vertical-align: middle; }
        .tabel-buku tr.nomor-kolom td { text-align: center; font-weight: 700; padding: .1rem; }
        .tabel-buku td.tengah { text-align: center; }
        .tabel-buku td.kosong-isi { height: 2.2rem; }
        .tabel-buku.kecil { font-size: .62rem; }
        .tabel-buku.kecil th, .tabel-buku.kecil td { padding: .2rem .25rem; }
        .catatan-buku { font-size: .7rem; margin-top: .8rem; color: #444; }
        .toolbar-cetak { max-width: 1180px; margin: 1rem auto 0; display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: .5rem; }

        @page { size: A4 landscape; margin: 12mm; }
        @media print {
            body { background: #fff; }
            .toolbar-cetak { display: none; }
            .lembar-buku { box-shadow: none; margin: 0; max-width: none; padding: 0; }
            .tabel-buku tr { break-inside: avoid; }
            .tabel-buku thead { display: table-header-group; }
        }
    </style>
</head>
<body>
    <div class="toolbar-cetak">
        <button type="button" class="btn btn-primary btn-sm" data-cetak><i class="bi bi-printer me-1"></i>Cetak / Simpan sebagai PDF</button>
        <a href="@yield('kembali', route('buku.index'))" class="btn btn-outline-secondary btn-sm">Kembali</a>
        @yield('penyaring')
        <x-kontrol-kop-surat />
        <x-kontrol-pengesahan />
    </div>

    <div class="lembar-buku">
        <x-kop-surat />

        <h1>Administrasi BPD<br>@yield('judul')<br>@yield('tahun-judul')</h1>
        <div class="sub">Desa {{ setting('identitas.nama_desa') }}, Kecamatan {{ setting('identitas.kecamatan') }}, Kabupaten {{ setting('identitas.kabupaten') }}</div>

        @yield('isi')

        <x-blok-pengesahan />

        @hasSection('catatan')
            <p class="catatan-buku">@yield('catatan')</p>
        @endif
    </div>
</body>
</html>
