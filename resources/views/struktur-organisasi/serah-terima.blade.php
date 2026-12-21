<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Berita Acara Serah Terima Arsip — Periode {{ $periode->nama }}</title>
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
        .judul-dokumen h2 { font-size: 1rem; font-weight: 700; text-decoration: underline; margin-bottom: .25rem; text-transform: uppercase; }
        .isi-dokumen { font-size: .92rem; line-height: 1.7; }
        .tabel-rincian { width: 100%; border-collapse: collapse; font-size: .85rem; margin: .75rem 0 1.25rem; }
        .tabel-rincian th, .tabel-rincian td { border: 1px solid #333; padding: .3rem .5rem; }
        .tabel-rincian th { text-align: left; background: #f3f4f6; }
        .tabel-rincian td.angka { text-align: center; width: 5rem; }
        .blok-tanda-tangan { margin-top: 2.5rem; display: flex; justify-content: space-between; gap: 1rem; }
        .blok-tanda-tangan .kolom { text-align: center; width: 48%; font-size: .9rem; }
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
            <h2>Berita Acara Serah Terima Arsip BPD</h2>
            <p class="fw-bold">Dari Periode {{ $periode->nama }} kepada Periode {{ $berjalan->nama }}</p>
        </div>

        <div class="isi-dokumen">
            <p>
                Pada hari ini, {{ now()->translatedFormat('l, d F Y') }}, bertempat di Sekretariat BPD Desa
                {{ setting('identitas.nama_desa') }}, kami yang bertanda tangan di bawah ini:
            </p>
            <p class="mb-1">
                1. <strong>{{ $pihakPertama['nama'] }}</strong>, {{ $pihakPertama['jabatan'] }} Periode {{ $periode->nama }},
                selanjutnya disebut <strong>PIHAK PERTAMA</strong>;
            </p>
            <p>
                2. <strong>{{ $pihakKedua['nama'] }}</strong>, {{ $pihakKedua['jabatan'] }} Periode {{ $berjalan->nama }},
                selanjutnya disebut <strong>PIHAK KEDUA</strong>;
            </p>
            <p>
                menerangkan bahwa PIHAK PERTAMA telah menyerahkan seluruh arsip dan dokumentasi pelaksanaan
                tugas BPD selama masa kepengurusan Periode {{ $periode->nama }}
                ({{ $periode->created_at->translatedFormat('d F Y') }} s/d
                {{ ($periode->diarsipkan_pada ?? now())->translatedFormat('d F Y') }}) kepada PIHAK KEDUA, dengan
                rincian sebagai berikut:
            </p>

            <table class="tabel-rincian">
                <tbody>
                    <tr><th>1. Surat masuk dan surat keluar</th><td class="angka">{{ $rincian['surat'] }}</td></tr>
                    <tr><th>2. Produk hukum (Perdes, rancangan, tata tertib, Keputusan BPD)</th><td class="angka">{{ $rincian['produk_hukum'] }}</td></tr>
                    <tr><th>&nbsp;&nbsp;&nbsp;a. di antaranya Keputusan BPD</th><td class="angka">{{ $rincian['keputusan_bpd'] }}</td></tr>
                    <tr><th>3. Rapat/kegiatan/musyawarah</th><td class="angka">{{ $rincian['rapat'] }}</td></tr>
                </tbody>
            </table>

            <p>
                Nomor surat keluar terakhir yang digunakan:
                <strong>{{ $suratKeluarTerakhir->nomor_surat ?? '(belum ada)' }}</strong>@if ($suratKeluarTerakhir) ({{ $suratKeluarTerakhir->tanggal_surat?->format('d-m-Y') }})@endif.
                Nomor Keputusan BPD terakhir yang digunakan:
                <strong>{{ $keputusanTerakhir->nomor ?? '(belum ada)' }}</strong>@if ($keputusanTerakhir) ({{ $keputusanTerakhir->tanggal_penetapan?->format('d-m-Y') }})@endif.
            </p>

            <p>
                Kondisi arsip: ____________________________________________________________________<br>
                Keterangan tambahan: _____________________________________________________________
            </p>

            <p class="mb-0">
                Demikian Berita Acara ini dibuat dengan sebenar-benarnya untuk dipergunakan sebagaimana mestinya.
            </p>
        </div>

        <div class="blok-tanda-tangan">
            <div class="kolom">
                <p class="fw-bold mb-0">PIHAK PERTAMA</p>
                <div class="ruang-ttd"></div>
                <p class="fw-bold text-decoration-underline mb-0">( {{ $pihakPertama['nama'] }} )</p>
                <p class="mb-0 small">{{ $pihakPertama['jabatan'] }}</p>
            </div>
            <div class="kolom">
                <p class="fw-bold mb-0">PIHAK KEDUA</p>
                <div class="ruang-ttd"></div>
                <p class="fw-bold text-decoration-underline mb-0">( {{ $pihakKedua['nama'] }} )</p>
                <p class="mb-0 small">{{ $pihakKedua['jabatan'] }}</p>
            </div>
        </div>
    </div>

    <div class="toolbar-cetak">
        <button type="button" class="btn btn-primary btn-sm" data-cetak>
            <i class="bi bi-printer me-1"></i>Cetak / Simpan sebagai PDF
        </button>
        <a href="{{ route('struktur-organisasi.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        <x-kontrol-kop-surat />
    </div>
</body>
</html>
