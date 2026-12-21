{{--
    Kop surat resmi BPD — logo BPD (kiri), identitas desa (tengah), logo
    Kabupaten/Pemda (kanan), dipakai pada semua surat dan formulir cetak.
    Tampil/tidaknya diatur kotak centang pada toolbar (lihat
    x-kontrol-kop-surat), bawaan tercentang (tampil). Perilaku di app.js
    (data-alih-tampil).
--}}
<style nonce="{{ csp_nonce() }}">
    .kop-surat-resmi { display: flex; align-items: center; gap: 1.1rem; border-bottom: 3px double #111; padding-bottom: .9rem; margin-bottom: 1.4rem; }
    .kop-surat-resmi.d-none { display: none !important; }
    .kop-surat-resmi img { height: 76px; width: auto; flex-shrink: 0; }
    .kop-surat-resmi .kop-teks { flex: 1; text-align: center; }
    .kop-surat-resmi .kop-teks h1 { font-size: 1.3rem; font-weight: 700; margin: 0; text-transform: uppercase; line-height: 1.25; }
    .kop-surat-resmi .kop-teks .kop-desa { font-size: 1.05rem; font-weight: 700; text-transform: uppercase; margin: .05rem 0 0; line-height: 1.25; }
    .kop-surat-resmi .kop-teks .kop-kecamatan { font-size: .92rem; font-weight: 700; text-transform: uppercase; margin: .05rem 0 0; line-height: 1.25; }
    .kop-surat-resmi .kop-teks .kop-alamat { font-size: .78rem; font-weight: 400; margin: .3rem 0 0; }
</style>
<div id="kopSurat" class="kop-surat-resmi">
    <img src="{{ gambar_pengaturan('identitas.logo_bpd', 'assets/images/logo-bpd.png') }}" alt="Logo BPD">
    <div class="kop-teks">
        <h1>Badan Permusyawaratan Desa</h1>
        <p class="kop-desa">Desa {{ setting('identitas.nama_desa') }}</p>
        <p class="kop-kecamatan">Kecamatan {{ setting('identitas.kecamatan') }} Kabupaten {{ setting('identitas.kabupaten') }}</p>
        <p class="kop-alamat">Alamat : {{ setting('identitas.alamat') }}</p>
    </div>
    <img src="{{ gambar_pengaturan('identitas.logo_purbalingga', 'assets/images/logo-purbalingga.png') }}" alt="Logo Kabupaten/Pemda">
</div>
