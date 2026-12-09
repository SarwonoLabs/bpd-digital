# Panduan Eskalasi Iklan Desanta (BPD Digital)

Dokumen ini menjelaskan cara kerja kebijakan iklan Desanta pasca penghapusan
"masa percobaan 6 bulan lalu terkunci" — aplikasi **selalu gratis dan
berfungsi penuh, tidak pernah terkunci**. Satu-satunya yang berubah seiring
umur pemasangan tanpa lisensi adalah **frekuensi iklan**.

## 1. Jadwal eskalasi

| Umur pemasangan | Halaman STAF (sejak hari pertama) | Halaman PUBLIK desa |
|---|---|---|
| 0–2 bulan | 15 menit | tidak ada iklan |
| 2–4 bulan | 10 menit | tidak ada iklan |
| 4–6 bulan | 5 menit | tidak ada iklan |
| 6–8 bulan | 3 menit | 15 menit |
| 8–10 bulan | 3 menit | 10 menit |
| 10–12 bulan | 3 menit | 5 menit |
| > 12 bulan | 3 menit | 3 menit |

Catatan:
- Halaman staf: banner tetap di footer + popup berkala (muncul sesuai
  jadwal di atas).
- Halaman publik desa (dilihat warga, bukan staf): **hanya popup berkala**,
  **tanpa** banner tetap — supaya tidak mengganggu pengunjung umum.
- Semua ini berhenti total begitu lisensi diaktifkan (sekali bayar atau
  berlangganan), terlepas dari umur pemasangan.
- Jadwal dari Desanta (`interval_popup_iklan_menit` di Master Data >
  Aplikasi Berlisensi) tetap dihormati **selama lebih ketat** dari tahap di
  atas — nilai mana pun yang lebih sering yang menang (`min()`).

## 2. Dasar perhitungan: tanggal pemasangan

- Dicatat **sekali** oleh migrasi `2026_12_07_120000_catat_tanggal_pemasangan`
  saat `php artisan migrate` pertama kali dijalankan pada pemasangan itu.
- Disimpan di tabel `pengaturan`, kunci `instalasi.dipasang_pada`, bersama
  tanda tangan HMAC-nya di `instalasi.dipasang_pada_tanda`
  (lihat `App\Support\KunciTanggalPemasangan`).
- **Tidak ada jalan sah untuk mengubah tanggal ini setelah migrasi berjalan**
  — kode sengaja tidak pernah menulis ulang kedua baris ini di luar migrasi.

### Apa yang terjadi bila baris ini dihapus/diubah manual (mis. lewat phpMyAdmin)

| Yang dilakukan | Akibatnya |
|---|---|
| Menghapus baris `instalasi.dipasang_pada` | Dianggap **sudah tua** → iklan paling sering (3 menit admin, publik ikut aktif) |
| Mengubah NILAI tanggal tanpa tahu rahasia HMAC | Tanda tangan lama tidak cocok → sama seperti dihapus, dianggap sudah tua |
| Menghapus baris tanda tangan saja | Sama seperti di atas |

Prinsipnya: **pemalsuan tidak pernah bisa melonggarkan jadwal iklan**, hanya
bisa memperburuknya. Ini sengaja dibuat terbalik dari intuisi "hapus data =
reset ke awal" — supaya menghapus baris ini tidak ada gunanya sama sekali
bagi yang mencoba menghindari iklan.

## 3. Cara verifikasi manual (lewat `php artisan tinker`)

Lihat status saat ini:

```php
$iklan = app(App\Http\Controllers\IklanController::class);
$iklan->tanggalPemasangan();        // Carbon|null
$iklan->bulanSejakPemasangan();     // int|null
$iklan->intervalPopupAdminMenit();  // menit, int
$iklan->intervalPopupPublikMenit(); // menit, int
$iklan->statusEskalasiIklan();      // array|null (null = sudah berlisensi)
$iklan->markupPublik();             // string|null (null = belum 6 bulan / sudah berlisensi)
```

Simulasikan pemasangan berumur N bulan (untuk pengujian saja — **jangan**
dijalankan di server produksi tanpa mengembalikan nilainya):

```php
use App\Models\Pengaturan;
use App\Support\KunciTanggalPemasangan;

// Simpan dulu nilai asli sebelum mengubah, supaya bisa dikembalikan:
$nilaiAsli = Pengaturan::ambil('instalasi.dipasang_pada');
$tandaAsli = Pengaturan::ambil('instalasi.dipasang_pada_tanda');

// Pasang tanggal 8 bulan lalu, BESERTA tanda tangan sahnya:
$nilai = now()->subMonths(8)->subMinute()->toIso8601String();
Pengaturan::simpan('instalasi.dipasang_pada', $nilai);
Pengaturan::simpan('instalasi.dipasang_pada_tanda', KunciTanggalPemasangan::tandaTangan($nilai));

// ... periksa IklanController di atas ...

// WAJIB dikembalikan setelah selesai menguji:
Pengaturan::simpan('instalasi.dipasang_pada', $nilaiAsli);
Pengaturan::simpan('instalasi.dipasang_pada_tanda', $tandaAsli);
```

## 4. Berkas terkait (untuk referensi developer)

| Berkas | Peran |
|---|---|
| `App\Support\KunciTanggalPemasangan` | Tanda tangan HMAC tanggal pemasangan |
| `App\Http\Controllers\IklanController` | Seluruh logika jadwal, markup banner/popup |
| `App\Http\Middleware\TampilkanIklan` | Menyisipkan markup ke respons HTML (staf & publik) |
| `App\Http\Controllers\DashboardController` | Mengirim `statusEskalasiIklan` ke view |
| `resources/views/dashboard.blade.php` | Banner info "Iklan Desanta" |
| `database/migrations/2026_12_07_120000_catat_tanggal_pemasangan.php` | Satu-satunya penulis tanggal pemasangan |
| `tests/Feature/IklanTest.php` | Seluruh skenario di atas sudah diuji otomatis |

## 5. Status verifikasi (2026-12-09)

Sudah diverifikasi langsung di database pengembangan (bukan hanya basis
data pengujian) lewat `tinker`, mencakup: pemasangan baru, pemasangan tua
8 bulan (tanda tangan sah), dan baris yang dipalsukan — semua nilai sesuai
tabel di atas. Migrasi `catat_tanggal_pemasangan` sudah dijalankan di
database pengembangan. Suite test penuh: **296 test, 295 passed, 1 skipped,
0 gagal**.
