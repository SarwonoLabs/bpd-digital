<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pengurus BPD — Periode {{ $periode->nama }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <style nonce="{{ csp_nonce() }}">
        body { background: #e5e7eb; }
        .lembar-data {
            max-width: 1050px;
            margin: 1.5rem auto;
            background: #fff;
            padding: 2.2rem 2.5rem;
            box-shadow: 0 4px 16px rgba(0,0,0,.12);
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
        }
        .lembar-data h1 { text-align: center; font-size: 1.25rem; font-weight: 700; text-transform: uppercase; margin-bottom: .2rem; }
        .lembar-data .sub { text-align: center; font-size: .9rem; font-weight: 600; margin-bottom: 1.3rem; text-transform: uppercase; }
        .tabel-data { width: 100%; border-collapse: collapse; font-size: .8rem; }
        .tabel-data th, .tabel-data td { border: 1.5px solid #000; padding: .4rem .55rem; vertical-align: middle; }
        .tabel-data th { text-align: center; font-weight: 700; text-transform: uppercase; }
        .tabel-data td.no { text-align: center; width: 3rem; }
        .tabel-data td.nama { text-transform: uppercase; font-weight: 600; }
        .catatan { font-size: .7rem; margin-top: .8rem; color: #444; }
        .toolbar-cetak { max-width: 1050px; margin: 1rem auto 0; display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: .5rem; }

        @page { size: A4 landscape; margin: 12mm; }
        @media print {
            body { background: #fff; }
            .toolbar-cetak { display: none; }
            .lembar-data { box-shadow: none; margin: 0; max-width: none; padding: 0; }
            .tabel-data tr { break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="toolbar-cetak">
        <button type="button" class="btn btn-primary btn-sm" data-cetak><i class="bi bi-printer me-1"></i>Cetak / Simpan sebagai PDF</button>
        <a href="{{ route('struktur-organisasi.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        @if ($semuaPeriode->count() > 1)
            <form method="GET" class="d-flex align-items-center gap-2 ms-2">
                <label class="small text-muted mb-0" for="periode">Periode</label>
                <select name="periode" id="periode" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
                    @foreach ($semuaPeriode as $p)
                        <option value="{{ $p->id }}" @selected($p->id === $periode->id)>{{ $p->nama }}{{ $p->aktif ? ' (berjalan)' : '' }}</option>
                    @endforeach
                </select>
            </form>
        @endif
        <x-kontrol-kop-surat />
        <x-kontrol-pengesahan />
    </div>

    <div class="lembar-data">
        <x-kop-surat />

        <h1>Data Pengurus Badan Permusyawaratan Desa (BPD)</h1>
        <div class="sub">Desa {{ setting('identitas.nama_desa') }}, Kecamatan {{ setting('identitas.kecamatan') }}, Kabupaten {{ setting('identitas.kabupaten') }} — Periode {{ $periode->nama }}</div>

        <table class="tabel-data">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Asal Kadus/Dusun</th>
                    <th>Alamat Rumah</th>
                    <th>No. HP</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengurus as $i => $orang)
                    <tr>
                        <td class="no">{{ $i + 1 }}.</td>
                        <td class="nama">{{ $orang->nama }}</td>
                        <td>{{ $orang->jabatan }}</td>
                        <td>{{ $orang->dusun ?: '—' }}</td>
                        <td>{{ $orang->alamat ?: '—' }}</td>
                        <td>{{ $orang->no_hp ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center py-4">Belum ada data pengurus pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>

        <p class="catatan">Dokumen ini memuat data pribadi — hanya untuk keperluan kelembagaan, jangan dipublikasikan.</p>

        <x-blok-pengesahan :periode="$periode" />
    </div>
</body>
</html>
