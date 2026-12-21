# Catatan Rilis — BPD Digital

## v1.0.1 — 21 Desember 2026

Pembaruan lanjutan: penyesuaian sejumlah modul administrasi dengan Tata
Tertib BPD, modul Artikel untuk warga, konten beranda yang bisa diatur
sendiri, kop surat resmi yang dirapikan, kolom pengesahan yang lebih merata
di dokumen cetak, serta tema tampilan publik yang bisa diganti.

### Administrasi sesuai Tata Tertib BPD

- Register baru: Buku Tamu, Inventaris BPD, dan Keuangan BPD
- Buku administrasi baru: Musyawarah Desa (Musdes), Musyawarah Rencana
  Pembangunan (Musrenbang), dan Pengawasan Pembangunan
- Klasifikasi surat dan kategori musyawarah pada agenda rapat
- Dokumen cetak baru: disposisi surat masuk, undangan rapat, dan serah
  terima jabatan pengurus
- Daftar Periksa rapat diperluas dengan kolom pengesahan

### Artikel & beranda publik

- Modul Artikel/pengumuman BPD untuk warga — pengurus inti menulis, warga
  membaca tanpa perlu akun; 3 artikel terbaru tampil di beranda
- Judul, deskripsi, dan kutipan di beranda publik kini bisa diatur sendiri
  lewat menu Pengaturan (beda isi tiap desa)
- Perbaikan tautan kartu "Sedang Berjalan" di dashboard aspirasi serta
  sejumlah penyesuaian tampilan pada perangkat mobile

### Kop surat & kolom pengesahan

- Tata letak kop surat resmi dirapikan: judul, nama desa, kecamatan/
  kabupaten, dan alamat kini memakai ukuran huruf berjenjang sesuai kop
  surat asli
- Kolom pengesahan (tanda tangan Ketua BPD) kini tersedia di Daftar Hadir
  dan dokumen lain yang sebelumnya belum memilikinya, tercentang otomatis
  bila stempel digital sudah dikonfigurasi

### Tema tampilan publik

- Superadmin kini bisa memilih tema tampilan halaman publik lewat menu Tema
  Tampilan, serta mengatur warna kustom per tema (tampilan bawaan tetap
  sama persis)

## v1.0.0 — 09 Desember 2026

Rilis pertama (Versi 1) BPD Digital — Sistem Informasi Badan Permusyawaratan
Desa sebagai mitra desa yang transparan, aspiratif, dan akuntabel.

### Modul yang tersedia

- **Aspirasi & Pengaduan** — pengajuan aspirasi warga tanpa perlu akun,
  pelacakan status via nomor tiket
- **Musyawarah & Rapat** — agenda, bahan rapat, kehadiran, notulen, keputusan,
  tindak lanjut, dokumentasi foto, dan laporan kegiatan (termasuk kegiatan
  yang dilaksanakan Pemdes/instansi lain)
- **Pengawasan Pembangunan** — dokumentasi kegiatan, progres fisik, dan
  temuan lapangan
- **APBDes & Kinerja** — monitoring dokumen anggaran dan realisasi program,
  dengan alur verifikasi
- **Produk Hukum & Administrasi** — register Perdes/Keputusan BPD, arsip
  surat masuk/keluar beserta berkas scan, dan lima Buku Administrasi BPD
  siap cetak
- **Partisipasi Masyarakat** — survei kebutuhan/kepuasan warga, usulan
  prioritas pembangunan, publikasi hasil musyawarah
- **Dashboard Kinerja** — ringkasan data lintas modul sesuai peran pengguna

### Peran pengguna

Superadmin · Ketua BPD · Sekretaris BPD · Anggota BPD · Pemerintah Desa ·
Masyarakat/warga (akses publik tanpa akun).

### Keamanan

reCAPTCHA v2 untuk formulir publik, validasi & penamaan acak berkas unggahan
di luar *document root*, header keamanan (CSP) pada setiap respons, serta
hak akses berbasis peran lewat middleware internal (tanpa paket otorisasi
pihak ketiga).
