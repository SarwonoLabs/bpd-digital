# Catatan Rilis — BPD Digital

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
