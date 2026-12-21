<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Hadir — {{ $rapat->judul }}</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
    <style nonce="{{ csp_nonce() }}">
        body { background: #e5e7eb; }
        .lembar-hadir {
            max-width: 800px;
            margin: 1.5rem auto;
            background: #fff;
            padding: 2.5rem 3rem;
            box-shadow: 0 4px 16px rgba(0,0,0,.12);
            font-family: Arial, Helvetica, sans-serif;
            color: #000;
        }
        .lembar-hadir h1 { text-align: center; font-size: 1.35rem; font-weight: 700; margin-bottom: 1.1rem; text-transform: uppercase; }
        .info-rapat { font-size: .85rem; font-weight: 600; margin-bottom: 1.1rem; text-transform: none; }
        .info-rapat td { padding: 0 .35rem 0 0; vertical-align: top; }
        .info-rapat td.agenda { white-space: pre-line; font-weight: 400; }
        .info-rapat td:first-child { white-space: nowrap; text-transform: uppercase; padding-right: 1.4rem; }
        .tabel-hadir { width: 100%; border-collapse: collapse; font-size: .8rem; }
        .tabel-hadir th, .tabel-hadir td { border: 1.5px solid #000; padding: .3rem .5rem; }
        .tabel-hadir th { text-align: center; font-weight: 700; text-transform: uppercase; padding: .5rem; }
        .tabel-hadir td { height: 2.9rem; text-transform: uppercase; vertical-align: middle; }
        .tabel-hadir td.no { text-align: center; width: 3.2rem; }
        .tabel-hadir td.ttd { width: 17%; vertical-align: top; font-size: .78rem; }
        .toolbar-cetak { max-width: 800px; margin: 1rem auto 0; display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: .5rem; }

        @page { size: A4 portrait; margin: 12mm; }
        @media print {
            body { background: #fff; }
            .toolbar-cetak { display: none; }
            .lembar-hadir { box-shadow: none; margin: 0; max-width: none; padding: 0; }
            .tabel-hadir tr { break-inside: avoid; }
        }
    </style>
</head>
<body>
    @php
        $mulai = \Illuminate\Support\Carbon::parse($rapat->waktu_mulai)->format('H.i');
        $selesai = $rapat->waktu_selesai ? \Illuminate\Support\Carbon::parse($rapat->waktu_selesai)->format('H.i') : null;
        $baris = $daftar->concat(array_fill(0, $kosong, ['nama' => '', 'jabatan' => '']));
    @endphp

    <div class="toolbar-cetak">
        <button type="button" class="btn btn-primary btn-sm" data-cetak><i class="bi bi-printer me-1"></i>Cetak / Simpan sebagai PDF</button>
        <a href="{{ route('rapat.show', $rapat) }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        <form method="GET" class="d-flex align-items-center gap-2 ms-2">
            <select name="sumber" class="form-select form-select-sm" style="width:auto" data-kirim-otomatis>
                <option value="peserta" @selected($sumber === 'peserta')>Nama dari peserta rapat</option>
                <option value="bagan" @selected($sumber === 'bagan')>Nama dari susunan BPD</option>
            </select>
            <label class="small text-muted mb-0" for="kosong">Baris kosong</label>
            <input type="number" id="kosong" name="kosong" min="0" max="30" value="{{ $kosong }}" class="form-control form-control-sm" style="width:4.5rem" data-kirim-otomatis>
        </form>
        <x-kontrol-kop-surat />
        <x-kontrol-pengesahan />
    </div>

    <div class="lembar-hadir">
        <x-kop-surat />

        <h1>Daftar Hadir BPD</h1>

        <table class="info-rapat">
            <tr><td>Hari / Tanggal</td><td>: {{ $rapat->tanggal->translatedFormat('l') }} / {{ $rapat->tanggal->translatedFormat('d F Y') }}</td></tr>
            <tr><td>Waktu</td><td>: {{ $mulai }} {{ $selesai ? 's.d. '.$selesai : 'sampai selesai' }}</td></tr>
            <tr><td>Tempat</td><td>: {{ $rapat->lokasi }}</td></tr>
            <tr><td>Acara</td><td>: {{ $rapat->judul }}</td></tr>
            @if ($rapat->penyelenggara)
                <tr><td>Penyelenggara</td><td>: {{ $rapat->penyelenggara }}</td></tr>
            @endif
            @if (filled($rapat->agenda))
                <tr><td>Agenda</td><td class="agenda">: {{ $rapat->agenda }}</td></tr>
            @endif
        </table>

        <table class="tabel-hadir">
            <thead>
                <tr>
                    <th rowspan="1" style="width:3.2rem">No</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th colspan="2">Tanda Tangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($baris as $i => $orang)
                    <tr>
                        <td class="no">{{ $i + 1 }}.</td>
                        <td>{{ $orang['nama'] }}</td>
                        <td>{{ $orang['jabatan'] }}</td>
                        {{-- Ganjil di kolom kiri, genap di kolom kanan, seperti formulir kertas. --}}
                        <td class="ttd">{{ $i % 2 === 0 ? ($i + 1).'.' : '' }}</td>
                        <td class="ttd">{{ $i % 2 === 1 ? ($i + 1).'.' : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if ($baris->isEmpty())
            <p class="text-center small mt-3">Belum ada nama. Tambahkan peserta rapat, atau isi susunan BPD.</p>
        @endif

        <x-blok-pengesahan />
    </div>
</body>
</html>
