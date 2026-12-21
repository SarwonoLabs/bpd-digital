<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Kinerja BPD {{ $tahun }} — Cetak</title>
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
        .bagian { margin-bottom: 1.4rem; font-size: .92rem; line-height: 1.6; }
        .bagian h3 { font-size: .95rem; font-weight: 700; text-transform: uppercase; margin-bottom: .4rem; }
        .tabel-tugas { width: 100%; border-collapse: collapse; font-size: .88rem; margin-bottom: .5rem; }
        .tabel-tugas th, .tabel-tugas td { border: 1px solid #333; padding: .3rem .5rem; }
        .tabel-tugas th { text-align: left; background: #f3f4f6; }
        .tabel-tugas td.angka { text-align: center; width: 5rem; }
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
            <h2>Laporan Kinerja Badan Permusyawaratan Desa</h2>
            <p class="fw-bold">Tahun {{ $tahun }}</p>
        </div>

        <div class="bagian">
            <h3>I. Dasar Hukum</h3>
            <ol class="mb-0">
                <li>Undang-Undang Nomor 6 Tahun 2014 tentang Desa beserta perubahannya;</li>
                <li>Peraturan Pemerintah tentang Peraturan Pelaksanaan Undang-Undang Desa;</li>
                <li>Peraturan Tata Tertib BPD {{ setting('identitas.nama_desa') }};</li>
                @foreach ($keputusanPenetapan as $k)
                    <li>{{ $k->labelJenis() }}@if ($k->nomor) Nomor {{ $k->nomor }}@endif tentang {{ $k->judul }};</li>
                @endforeach
            </ol>
        </div>

        <div class="bagian">
            <h3>II. Pelaksanaan Tugas</h3>
            <table class="tabel-tugas">
                <tbody>
                    <tr><th>1. Penyerapan dan penyaluran aspirasi masyarakat</th><td class="angka">{{ $pelaksanaan['aspirasi'] }}</td></tr>
                    <tr><th>&nbsp;&nbsp;&nbsp;a. Aspirasi yang telah selesai ditindaklanjuti</th><td class="angka">{{ $pelaksanaan['aspirasi_selesai'] }}</td></tr>
                    <tr><th>2. Rapat internal BPD</th><td class="angka">{{ $pelaksanaan['rapat_internal'] }}</td></tr>
                    <tr><th>3. Musyawarah Desa (strategis)</th><td class="angka">{{ $pelaksanaan['musdes'] }}</td></tr>
                    <tr><th>4. Musyawarah Perencanaan Pembangunan Desa</th><td class="angka">{{ $pelaksanaan['musrenbang'] }}</td></tr>
                    <tr><th>5. Kegiatan/undangan pihak lain yang dihadiri</th><td class="angka">{{ $pelaksanaan['kegiatan_luar'] }}</td></tr>
                    <tr><th>6. Produk hukum yang dibahas/ditetapkan</th><td class="angka">{{ $pelaksanaan['produk_hukum'] }}</td></tr>
                    <tr><th>7. Temuan pengawasan pembangunan desa</th><td class="angka">{{ $pelaksanaan['temuan_pengawasan'] }}</td></tr>
                    <tr><th>&nbsp;&nbsp;&nbsp;a. Temuan yang telah selesai ditindaklanjuti</th><td class="angka">{{ $pelaksanaan['temuan_selesai'] }}</td></tr>
                </tbody>
            </table>
        </div>

        <div class="bagian">
            <h3>III. Hasil Evaluasi dan Catatan</h3>
            @forelse ($catatan as $c)
                <p>{{ $loop->iteration }}. {{ $c->isi }} <span class="text-muted" style="font-size:.8rem">({{ $c->created_at?->translatedFormat('d F Y') }}@if ($c->dicatatOleh), {{ $c->dicatatOleh->name }}@endif)</span></p>
            @empty
                <p class="mb-0">Belum ada catatan hasil evaluasi tercatat untuk tahun {{ $tahun }}.</p>
            @endforelse
        </div>

        <div class="bagian">
            <h3>IV. Penutup</h3>
            <p class="mb-0">Demikian Laporan Kinerja Badan Permusyawaratan Desa {{ setting('identitas.nama_desa') }} Tahun {{ $tahun }} disusun sebagai bentuk pertanggungjawaban dan transparansi pelaksanaan tugas BPD kepada masyarakat Desa {{ setting('identitas.nama_desa') }}.</p>
        </div>

        <x-blok-pengesahan />
    </div>

    <div class="toolbar-cetak">
        <button type="button" class="btn btn-primary btn-sm" data-cetak>
            <i class="bi bi-printer me-1"></i>Cetak / Simpan sebagai PDF
        </button>
        <form method="GET" class="d-flex align-items-center gap-2">
            <label class="small text-muted mb-0" for="tahun">Tahun</label>
            <select name="tahun" id="tahun" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
                @foreach (range(now()->year, now()->year - 5) as $t)
                    <option value="{{ $t }}" @selected($t === $tahun)>{{ $t }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('administrasi.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        <x-kontrol-kop-surat />
        <x-kontrol-pengesahan />
    </div>
</body>
</html>
