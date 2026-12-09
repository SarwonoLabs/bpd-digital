<p align="center">
  <img src="public/assets/images/logo-bpd.png" alt="Logo BPD Digital" width="120">
</p>

<h1 align="center">BPD Digital</h1>

<p align="center">
  Sistem Informasi Badan Permusyawaratan Desa Sebagai Mitra Desa yang<br>
  Transparan, Aspiratif, dan Akuntabel
</p>

<p align="center">
  Dikembangkan oleh <a href="https://desanta.id"><strong>desanta.id</strong></a>
</p>

---

## Tentang Aplikasi

**BPD Digital** adalah aplikasi web untuk mendukung tugas kelembagaan Badan
Permusyawaratan Desa (BPD) — mulai dari menampung aspirasi dan pengaduan
warga, mengelola musyawarah dan rapat, mengawal pembangunan desa, memantau
APBDes, mengarsipkan produk hukum, hingga membuka ruang partisipasi
masyarakat secara digital. Aplikasi ini dibangun dengan standar keamanan
yang ketat (reCAPTCHA, validasi berkas, proteksi akses berbasis peran) agar
layak dipakai oleh instansi pemerintahan desa.

### Modul Utama

| Modul | Fungsi |
|---|---|
| Aspirasi & Pengaduan | Pengajuan aspirasi warga tanpa perlu akun, pelacakan status via nomor tiket |
| Musyawarah & Rapat | Agenda, bahan rapat, kehadiran, notulen, keputusan, tindak lanjut, dokumentasi foto, dan laporan kegiatan (termasuk kegiatan yang dilaksanakan Pemdes/instansi lain) |
| Pengawasan Pembangunan | Dokumentasi kegiatan, progres fisik, dan temuan lapangan |
| APBDes & Kinerja | Monitoring dokumen anggaran dan realisasi program, dengan alur verifikasi |
| Produk Hukum & Administrasi | Register Perdes/Keputusan BPD, arsip surat masuk/keluar beserta berkas scan, dan lima Buku Administrasi BPD siap cetak |
| Partisipasi Masyarakat | Survei kebutuhan/kepuasan warga, usulan prioritas pembangunan, publikasi hasil musyawarah |
| Dashboard Kinerja | Ringkasan data lintas modul sesuai peran pengguna |

### Peran Pengguna

Superadmin · Ketua BPD · Sekretaris BPD · Anggota BPD · Pemerintah Desa ·
Masyarakat/warga (akses publik tanpa akun).

## Teknologi yang Digunakan

| Komponen | Versi |
|---|---|
| [PHP](https://www.php.net) | ^8.3 (direkomendasikan 8.4) |
| [Laravel](https://laravel.com) | ^13.17 |
| [MySQL](https://www.mysql.com) | 8.0 ke atas |
| [Bootstrap](https://getbootstrap.com) | ^5.3 |
| [Vite](https://vitejs.dev) | ^8.0 |
| [Node.js](https://nodejs.org) | 20 LTS ke atas (direkomendasikan) |
| [Intervention Image](https://image.intervention.io) | ^4.3 |
| [Chart.js](https://www.chartjs.org) | ^4.5 |
| [Bootstrap Icons](https://icons.getbootstrap.com) | ^1.13 |

Arsitektur: Laravel murni tanpa paket otorisasi pihak ketiga (hak akses
berbasis peran ditangani lewat middleware internal), reCAPTCHA v2 untuk
formulir publik, unggahan berkas yang divalidasi & diberi nama acak di luar
*document root*, dan header keamanan (CSP) pada setiap respons.

## Instalasi

### Prasyarat

- PHP 8.3 atau lebih baru, dengan ekstensi `gd`, `pdo_mysql`, `mbstring`, `fileinfo`
- Composer 2
- Node.js 20 LTS ke atas beserta npm
- Server MySQL 8.0 ke atas

### Langkah Instalasi

```bash
# 1. Klon repositori
git clone <url-repositori-anda> bpd-digital
cd bpd-digital

# 2. Pasang dependensi PHP & JavaScript
composer install
npm install

# 3. Siapkan berkas lingkungan
cp .env.example .env
php artisan key:generate

# 4. Atur koneksi database di .env, lalu buat basis datanya
#    DB_DATABASE, DB_USERNAME, DB_PASSWORD disesuaikan dengan server Anda
mysql -u root -p -e "CREATE DATABASE bpd_digital CHARACTER SET utf8mb4"

# 5. Jalankan migrasi beserta data awal (akun contoh, bidang, kategori)
php artisan migrate --seed

# 6. Tautkan disk publik (dipakai untuk logo, favicon, foto profil)
php artisan storage:link

# 7. Bangun aset front-end
npm run build

# 8. Jalankan server pengembangan
php artisan serve
```

Aplikasi dapat diakses di `http://localhost:8000`. Untuk pengembangan dengan
*hot reload* aset, jalankan `npm run dev` di terminal terpisah.

### Akun Contoh (Hasil Seeding)

Seluruh akun memakai kata sandi awal **`BpdDigital#2026`** dan **wajib
diganti saat pertama kali masuk**:

| Peran | Email |
|---|---|
| Superadmin | `superadmin@bpd-digital.test` |
| Ketua BPD | `ketua@bpd-digital.test` |
| Sekretaris BPD | `sekretaris@bpd-digital.test` |
| Anggota BPD | `anggota@bpd-digital.test` |
| Pemerintah Desa | `pemdes@bpd-digital.test` |

Ganti data ini sebelum aplikasi dipakai secara nyata oleh desa Anda.

### Konfigurasi Lanjutan

Setelah masuk sebagai Superadmin, buka halaman **Pengaturan Sistem** untuk:

- Mengisi identitas desa (nama, kecamatan, kabupaten, alamat, tagline);
- Mengunggah logo BPD, logo kabupaten/Pemda, dan favicon;
- Mengaktifkan reCAPTCHA v2 per formulir (kunci diperoleh dari
  [Google reCAPTCHA Admin](https://www.google.com/recaptcha/admin));
- Menambahkan tautan footer (situs desa, situs Pemda, dan lainnya).

### Struktur Organisasi BPD

Bagan struktur tampil di halaman publik (`/struktur-bpd`) dan diatur pengurus inti di menu
**Struktur Organisasi**. Jabatan diketik bebas dan jumlah kotak tiap baris tidak dibatasi, jadi
bisa disesuaikan dengan susunan BPD tiap desa.

### Arsip Surat & Buku Administrasi

**Arsip Surat** mencatat surat masuk dan keluar beserta berkas scan-nya (satu atau banyak halaman,
gambar atau PDF). **Buku Administrasi** mencetak lima buku BPD dari data yang sudah ada — tanpa
mengetik ulang:

| Buku | Sumber data |
|---|---|
| Data Anggota (format Buku Anggota dan format Rekap) | Struktur Organisasi + biodata anggota |
| Data Keputusan | Register Produk Hukum |
| Data Kegiatan | Daftar Rapat/Kegiatan dan Pengawasan Pembangunan |
| Data Agenda | Arsip Surat (masuk dan keluar) |
| Ekspedisi | Surat keluar pada Arsip Surat |

Bila BPD hanya diundang pada kegiatan yang dilaksanakan Pemdes atau instansi lain, buat di Daftar
Rapat dengan jenis **Kegiatan Pihak Lain**, lalu lengkapi dokumentasi foto, notulen, daftar hadir
(cetak, atau scan hasil tanda tangan), dan cetak **Laporan Kegiatan**. Surat undangannya dapat
dikaitkan dari Arsip Surat.

NIK dan No. KK anggota disimpan terenkripsi, hanya terlihat oleh pengurus inti, dan tidak pernah
tampil di halaman publik. Setiap pembukaannya tercatat di jejak audit.

**Kolom pengesahan & stempel digital.** Setiap lembar cetak (kelima buku, Data Pengurus, Laporan
Kegiatan) punya kotak centang di toolbar: *Kolom pengesahan* (tempat/tanggal, jabatan, dan nama
Ketua dari kotak teratas bagan struktur periode berjalan) dan *Bubuhkan stempel*. Stempel diunggah
Superadmin di **Pengaturan → Stempel Digital** (PNG transparan disarankan), disimpan di disk privat
dan hanya tampil bagi pengguna yang login. Aplikasi tidak membawa stempel bawaan — tiap desa
mengunggah stempelnya sendiri.

### Keamanan & Cadangan

Dua menu khusus Superadmin di grup **Sistem**:

- **Keamanan & Audit** — skor dan daftar periksa konfigurasi (mode debug, kata sandi bawaan,
  HTTPS, kuki sesi, reCAPTCHA, usia cadangan), pengaturan reCAPTCHA per formulir, akun yang
  terkunci (dapat dibuka), jejak audit yang bisa dicari/disaring, dan pembersihan log lama.
- **Cadangan Data** — buat, unduh, dan hapus cadangan basis data (`.sql`, hanya MySQL/MariaDB).
  Berkas disimpan di `storage/app/private/cadangan` dan memuat hash kata sandi, jadi simpan
  salinannya di luar server dan jangan dibagikan.

Aktifkan penjadwal (cadangan harian 01:30 dengan 7 berkas terbaru, serta pembersihan jejak
audit mingguan) dengan satu entri cron:

```bash
* * * * * cd /path/ke/bpd-digital && php artisan schedule:run >> /dev/null 2>&1
```

Cadangan manual: `php artisan db:cadangkan --catatan="..." --sisakan=7`. Pulihkan dengan
`mysql -u root -p nama_database < cadangan-xxxx.sql`.

Untuk produksi setel di `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://...`,
`SESSION_SECURE_COOKIE=true`.

### Pengujian

```bash
php artisan test
```

### Iklan Desanta & Lisensi Bebas-Iklan

Khusus salinan yang didistribusikan langsung oleh Desanta (kode
terenkripsi Hasbin): menu **Sistem → Lisensi BPD Digital** (khusus
Superadmin) menampilkan status lisensi pemasangan ini, harga lisensi
terkini (dari Desanta), dan formulir aktivasi.

- Selama **belum berlisensi**, satu pita iklan kecil milik Desanta tampil
  di bagian bawah halaman — **hanya pada halaman staf yang sudah login**,
  tidak pernah pada halaman publik desa (lihat `App\Http\Middleware\TampilkanIklan`).
- Harga dan konten iklan diambil berkala dari server Desanta (penjadwal
  `iklan-sinkron`, setiap 15 menit) dan disimpan sebagai snapshot lokal;
  kegagalan jaringan tidak mengganggu aplikasi, snapshot lama tetap dipakai.
- Pemasangan ini juga melapor-diri ke Desanta setiap hari (penjadwal
  `iklan-lapor`): domain, nama desa, versi, dan status lisensi — dipakai
  Desanta untuk memantau desa mana saja yang memasang BPD Digital.
- Untuk menghilangkan iklan, hubungi Desanta (kontak tercantum di halaman
  Lisensi) untuk membayar lisensi, lalu masukkan **kode desa** sendiri di
  halaman tersebut — bukan kunci/kode acak, sebab yang mengaktivasi
  memang sudah tahu kode desanya. Yang benar-benar mengamankannya adalah
  domain pemasangan ini, yang harus sudah ditetapkan petugas Desanta lebih
  dulu pada data pelanggan terkait; lisensi untuk desa lain tetap tertolak
  di pemasangan ini walau kode desanya diketikkan, karena domainnya tidak
  akan cocok. Lisensi diperpanjang otomatis (penjadwal `lisensi-perbarui`)
  selama pemasangan ini masih aktif.
- Desanta menawarkan dua paket, keduanya ditampilkan di halaman Lisensi:
  **sekali beli** (seumur hidup, tidak kedaluwarsa) dan **berlangganan**
  (1 tahun, iklan tampil lagi bila tidak diperpanjang).
- **Aplikasi ini selalu gratis dan berfungsi penuh, tanpa pernah terkunci.**
  Tanggal pemasangan dicatat otomatis sekali saat pertama kali
  `php artisan migrate` dijalankan (lihat migrasi `catat_tanggal_pemasangan`)
  — dasar jadwal eskalasi FREKUENSI iklan berikut, bukan tenggat yang
  berujung terkunci. Iklan di halaman staf tampil tiap 15 menit pada 2 bulan
  pertama, 10 menit pada bulan ke-2–4, 5 menit pada bulan ke-4–6, lalu 3
  menit setelah 6 bulan. Halaman publik desa (dilihat warga, bukan staf)
  TIDAK menampilkan iklan sama sekali pada 6 bulan pertama, lalu mulai
  menampilkan popup berkala (tanpa banner tetap) dengan jadwal yang sama —
  15/10/5/3 menit, digeser mulai bulan ke-6. Info jadwal ini tampil di
  dashboard staf sejak hari pertama.

Aktifkan ketiga penjadwal ini lewat entri cron yang sama dengan cadangan
basis data di atas (`php artisan schedule:run`).

## Lisensi & Penggunaan oleh Desa Lain

BPD Digital dikembangkan oleh **[desanta.id](https://desanta.id)** dan
disediakan **gratis** untuk digunakan oleh BPD/Pemerintah Desa mana pun di
Indonesia. Syarat utamanya: atribusi "Dikembangkan oleh desanta.id" beserta
tautan ke **desanta.id** — yang sudah tersedia baku di footer halaman
publik maupun sidebar halaman admin — **tidak boleh dihapus atau
disembunyikan**. Salinan yang didistribusikan langsung oleh Desanta
menampilkan iklan Desanta selama belum berlisensi — lihat bagian
[Iklan Desanta & Lisensi Bebas-Iklan](#iklan-desanta--lisensi-bebas-iklan)
di atas.

Ketentuan lengkap tersedia di [`LISENSI.md`](LISENSI.md). Dengan memasang
atau menggunakan aplikasi ini, Anda dianggap menyetujui ketentuan tersebut.

## Dukungan

Pertanyaan, kerja sama, atau kebutuhan kustomisasi dapat disampaikan
melalui **[desanta.id](https://desanta.id)**.

## Versi PHP dan keamanan (selaras dengan modul-excel dan desanta)

- **PHP 8.4 atau lebih baru.** Paket Symfony 8 di `composer.lock` menuntut PHP >= 8.4.1, jadi `composer.json` meminta `^8.4`.
  Jangan menulis nomor patch (mis. `^8.4.26`): hosting terkelola (Hostinger) menambal PHP lewat *backport* tanpa mengubah nomor versi yang dilaporkan,
  dan syarat patch yang tinggi membuat `vendor/composer/platform_check.php` menolak semua halaman. Untuk memastikan patch terpasang, lihat **Build Date** di PHP Info hosting.
- **Debug tidak bisa bocor.** `APP_DEBUG` otomatis dimatikan di produksi dan di domain publik apa pun isi `.env` (`App\Support\DebugGuard`);
  hanya `localhost`, `127.0.0.1`, `*.test`, dan `*.localhost` yang boleh menampilkannya. Bila `.env` masih salah, halaman **Pemeriksaan Keamanan** tetap menandainya.
- **Produksi di balik HTTPS** (`APP_ENV=production` dan `APP_URL=https://...`): tautan dipaksa https dan cookie sesi otomatis hanya lewat koneksi aman.
- **Host dan proxy:** isi `TRUSTED_HOSTS` (host tambahan) dan `TRUSTED_PROXIES` bila di belakang proxy/CDN. Header Host palsu ditolak.
- **`public/.htaccess`** hanya mengizinkan `index.php` dijalankan, serta menolak berkas tersembunyi (`.env`, `.git`) dan cadangan/log/arsip.
- **Kode:** tidak ada `eval`, `exec`, `unserialize`, `decrypt()` mentah, `include`/template dinamis, maupun `{!! !!}`. Tes `KeamananTest` memindai kode dan gagal bila pola itu muncul,
  serta memastikan setiap rute di luar daftar publik wajib login.
- **Kata sandi admin bawaan** (`SANDI_BAWAAN_ADMIN`) bersifat publik di kode. Setel nilai Anda sendiri di `.env` sebelum seeding produksi, dan ganti segera setelah masuk pertama.
- Di server: `composer install --no-dev --optimize-autoloader`, `APP_DEBUG=false`, jaga `APP_KEY` tetap rahasia, dan perbarui PHP secara berkala.
