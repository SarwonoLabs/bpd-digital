<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Undangan — {{ $rapat->judul }}</title>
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
            font-size: .98rem;
        }
        .kop-tanggal { text-align: right; margin-bottom: 1rem; }
        .tabel-undangan td { padding: .08rem .5rem .08rem 0; vertical-align: top; }
        .tabel-undangan td:first-child { white-space: nowrap; padding-right: 1rem; }
        .isi-surat { margin-top: 1.2rem; line-height: 1.7; }
        .ruang-tanda-tangan { margin-top: 2.5rem; display: flex; justify-content: flex-end; }
        .ruang-tanda-tangan .kolom { text-align: center; width: 260px; }
        .ruang-ttd { height: 70px; }
        .tembusan { margin-top: 2rem; font-size: .9rem; }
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
        $mulai = \Illuminate\Support\Carbon::parse($rapat->waktu_mulai)->format('H.i');
        $selesai = $rapat->waktu_selesai ? \Illuminate\Support\Carbon::parse($rapat->waktu_selesai)->format('H.i') : null;
    @endphp

    <div class="lembar-cetak">
        <x-kop-surat />

        <div class="kop-tanggal">{{ setting('identitas.nama_desa') }}, __________ {{ $rapat->tanggal->format('Y') }}</div>

        <table class="tabel-undangan">
            <tr><td>Nomor</td><td>: ______________________________</td></tr>
            <tr><td>Sifat</td><td>: ______________________________</td></tr>
            <tr><td>Lampiran</td><td>: ______________________________</td></tr>
            <tr><td>Hal</td><td>: Undangan {{ $rapat->labelJenis() }}</td></tr>
        </table>

        <table class="tabel-undangan mt-2">
            <tr><td>Yth.</td><td>Bapak/Ibu ______________________________</td></tr>
            <tr><td></td><td>di</td></tr>
            <tr><td></td><td>&nbsp;&nbsp;&nbsp;Tempat</td></tr>
        </table>

        <div class="isi-surat">
            <p>Dengan hormat,</p>
            <p>
                Sehubungan dengan {{ \Illuminate\Support\Str::lower($rapat->judul) }}, kami mengundang Bapak/Ibu
                untuk menghadiri {{ \Illuminate\Support\Str::lower($rapat->labelJenis()) }} Badan Permusyawaratan
                Desa (BPD) {{ setting('identitas.nama_desa') }} yang akan dilaksanakan pada:
            </p>
            <table class="tabel-undangan">
                <tr><td>Hari/Tanggal</td><td>: {{ $rapat->tanggal->translatedFormat('l, d F Y') }}</td></tr>
                <tr><td>Waktu</td><td>: {{ $mulai }} {{ $selesai ? 's.d. '.$selesai : 'sampai selesai' }} WIB</td></tr>
                <tr><td>Tempat</td><td>: {{ $rapat->lokasi }}</td></tr>
                <tr><td>Acara</td><td>: {{ \Illuminate\Support\Str::limit($rapat->agenda, 150) }}</td></tr>
                <tr><td>Pakaian</td><td>: ______________________________</td></tr>
            </table>
            <p>
                Bahan rapat akan disampaikan sebelum musyawarah dimulai agar dapat dipelajari terlebih dahulu.
                Mengingat pentingnya acara tersebut, kami mohon Bapak/Ibu dapat hadir tepat waktu.
            </p>
            <p>Demikian undangan ini kami sampaikan. Atas perhatian dan kehadiran Bapak/Ibu, kami ucapkan terima kasih.</p>
        </div>

        <div class="ruang-tanda-tangan">
            <div class="kolom">
                <p class="mb-0">Ketua BPD {{ setting('identitas.nama_desa') }},</p>
                <div class="ruang-ttd"></div>
                <p class="fw-bold text-decoration-underline mb-0">( ___________________________ )</p>
            </div>
        </div>

        <div class="tembusan">
            <p class="mb-1">Tembusan:</p>
            <ol class="mb-0">
                <li>Kepala Desa {{ setting('identitas.nama_desa') }};</li>
                <li>Camat {{ setting('identitas.kecamatan') }};</li>
                <li>Arsip.</li>
            </ol>
        </div>
    </div>

    <div class="toolbar-cetak">
        <button type="button" class="btn btn-primary btn-sm" data-cetak>
            <i class="bi bi-printer me-1"></i>Cetak / Simpan sebagai PDF
        </button>
        <a href="{{ route('rapat.show', $rapat) }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        <x-kontrol-kop-surat />
    </div>
</body>
</html>
