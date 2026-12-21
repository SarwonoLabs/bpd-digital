@extends('layouts.app')

@section('title', 'Panduan Penggunaan')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Panduan Penggunaan</h1>
    <p class="text-muted small mb-0">
        Ringkasan cara memakai setiap modul BPD Digital. Akses beberapa menu dapat berbeda sesuai peran
        Anda (Superadmin, Ketua BPD, Sekretaris BPD, Anggota BPD, atau Pemerintah Desa).
    </p>
</div>

<div class="stat-card mb-4">
    <h2 class="h6 fw-bold mb-3"><i class="bi bi-flag me-2"></i>Langkah Pertama Memakai Aplikasi</h2>
    <p class="small text-muted">Baru pertama kali memakai BPD Digital? Ikuti urutan ini dari awal:</p>
    <ol class="small mb-0">
        <li class="mb-2"><strong>Masuk</strong> dengan akun yang diberikan Superadmin/Ketua BPD. Bila kata sandi dinilai masih lemah, Anda akan diarahkan untuk menggantinya dulu lewat menu <strong>Profil Saya</strong> sebelum bisa memakai menu lain.</li>
        <li class="mb-2"><strong>Lengkapi identitas desa</strong> (nama desa, kecamatan, kabupaten, alamat, logo) di menu <strong>Pengaturan Sistem</strong> — menu ini hanya bisa dibuka akun Superadmin. Identitas ini otomatis muncul di kop surat, buku administrasi, dan semua dokumen cetak.</li>
        <li class="mb-2"><strong>Susun Struktur Organisasi</strong>: tambahkan kotak Ketua, Wakil Ketua, Sekretaris, Anggota, dan Bidang pada menu <strong>Struktur Organisasi</strong>, lalu lengkapi biodata masing-masing (NIK/KK tersimpan terenkripsi) untuk keperluan Buku Anggota dan dokumen tanda tangan.</li>
        <li class="mb-2"><strong>Buat akun staf lain</strong> lewat menu <strong>Akun Pengguna</strong> (hanya bisa dibuka Ketua BPD atau Superadmin) sesuai peran masing-masing (Sekretaris, Anggota, atau akun Pemerintah Desa).</li>
        <li class="mb-2">Setelah itu, mulai catat kegiatan sehari-hari: rapat/musyawarah, surat masuk-keluar, aspirasi warga, dan pengawasan pembangunan — detail tiap modul ada pada bagian di bawah ini.</li>
        <li class="mb-0">Sewaktu-waktu butuh dokumen cetak (buku administrasi, surat, laporan kinerja, dsb.), buka modulnya lalu tekan tombol <strong>Cetak</strong> — hasilnya siap ditandatangani basah atau disimpan sebagai PDF.</li>
    </ol>
</div>

<div class="stat-card">
    <div class="accordion" id="panduanStaf">

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#s1">
                    <i class="bi bi-chat-left-text me-2"></i>Aspirasi & Pengaduan
                </button>
            </h2>
            <div id="s1" class="accordion-collapse collapse show" data-bs-parent="#panduanStaf">
                <div class="accordion-body small">
                    <ul class="mb-0">
                        <li>Menu <strong>Daftar Aspirasi</strong> menampilkan seluruh aspirasi/pengaduan warga yang masuk lewat halaman publik.</li>
                        <li>Buka salah satu aspirasi untuk melihat detail dan lampiran foto, lalu ubah statusnya: diterima → diverifikasi → dibahas → disalurkan → ditindaklanjuti → selesai.</li>
                        <li>Warga memantau perkembangan ini sendiri lewat nomor tiket di halaman "Cek Status Aspirasi" publik — tidak perlu dihubungi manual untuk tiap perubahan status.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s2">
                    <i class="bi bi-people me-2"></i>Musyawarah & Rapat
                </button>
            </h2>
            <div id="s2" class="accordion-collapse collapse" data-bs-parent="#panduanStaf">
                <div class="accordion-body small">
                    <p class="fw-semibold mb-1">Langkah membuat dan menuntaskan satu rapat:</p>
                    <ol>
                        <li>Buka <strong>Daftar Rapat</strong> (atau <strong>Kalender Rapat</strong>) lalu tekan tambah. Pilih <strong>Jenis Rapat</strong>: Rapat Internal, Musyawarah Desa, atau Kegiatan Pihak Lain.</li>
                        <li>Jika jenisnya <strong>Musyawarah Desa</strong>, pilih juga <strong>Kategori</strong>: <em>Strategis</em> (musdes biasa — penetapan Perdes, pengisian BPD, dsb.) atau <em>Musrenbangdes</em> (perencanaan pembangunan) — pilihan ini menentukan rapat masuk ke Buku Keputusan Musdes atau Buku Keputusan Musrenbangdes.</li>
                        <li>Sebelum hari-H, cetak <strong>Surat Undangan</strong> dari halaman detail rapat (tombol di toolbar) untuk dikirim ke peserta/pihak terkait.</li>
                        <li>Gunakan <strong>Daftar Periksa</strong> (tombol di halaman detail rapat) untuk mengecek kelengkapan dokumen musyawarah — otomatis menandai ☑/☐ untuk agenda, surat terkait, daftar hadir, dokumentasi, notulen, dan keputusan.</li>
                        <li>Saat/sesudah rapat: tandai kehadiran peserta, tulis notulen, catat keputusan, dan buat tindak lanjut beserta status penyelesaiannya — semua ada di halaman detail rapat.</li>
                        <li>Unggah dokumentasi foto kegiatan, lalu cetak <strong>Berita Acara</strong>/<strong>Laporan</strong> dari halaman yang sama.</li>
                        <li>Centang <strong>"Publikasikan"</strong> pada musyawarah desa agar jadwal dan hasilnya dapat dilihat warga di halaman Partisipasi publik.</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s3">
                    <i class="bi bi-cone-striped me-2"></i>Pengawasan Pembangunan
                </button>
            </h2>
            <div id="s3" class="accordion-collapse collapse" data-bs-parent="#panduanStaf">
                <div class="accordion-body small">
                    <ul class="mb-0">
                        <li>Staf BPD mana pun (bukan hanya pengurus inti) dapat mencatat kegiatan pembangunan yang diawasi, lengkap dengan dokumentasi foto dan progres fisik berkala.</li>
                        <li>Temuan lapangan dicatat per kegiatan dan diberi status tindak lanjutnya.</li>
                        <li>Mengubah data dasar kegiatan hanya dapat dilakukan oleh pembuatnya sendiri atau pengurus inti.</li>
                        <li>Pemerintah Desa dapat melihat seluruh data di modul ini, tetapi tidak mencatat.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s4">
                    <i class="bi bi-bar-chart-line me-2"></i>APBDes & Kinerja
                </button>
            </h2>
            <div id="s4" class="accordion-collapse collapse" data-bs-parent="#panduanStaf">
                <div class="accordion-body small">
                    <ul class="mb-0">
                        <li>Unggah dokumen anggaran (APBDes, LPJ, dsb.) dan catat program/realisasinya pada menu <strong>Monitoring APBDes</strong>. Staf BPD maupun Pemerintah Desa dapat mencatat di sini.</li>
                        <li>Verifikasi realisasi program dan pengelolaan catatan evaluasi dibatasi untuk pengurus inti BPD.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s5">
                    <i class="bi bi-journal-bookmark me-2"></i>Produk Hukum & Administrasi
                </button>
            </h2>
            <div id="s5" class="accordion-collapse collapse" data-bs-parent="#panduanStaf">
                <div class="accordion-body small">
                    <p class="fw-semibold mb-1">Mencatat surat:</p>
                    <ol>
                        <li>Buka <strong>Arsip Surat</strong> → tambah, pilih arah (masuk/keluar), isi nomor, tanggal, dan <strong>Kode Klasifikasi</strong> (ketik beberapa huruf untuk melihat saran kode resmi) serta <strong>Sifat</strong> (Biasa/Segera/Sangat Segera).</li>
                        <li>Untuk surat <strong>masuk</strong>, isi juga "Diteruskan kepada" dan catatan disposisi bila sudah ada instruksi pimpinan, lalu cetak <strong>Lembar Disposisi</strong> dari halaman detail surat — tombol ini hanya muncul untuk surat masuk.</li>
                        <li>Lampirkan berkas/scan surat pada halaman detail bila diperlukan.</li>
                    </ol>
                    <p class="fw-semibold mb-1 mt-3">Buku Administrasi &amp; laporan siap cetak:</p>
                    <ul class="mb-0">
                        <li><strong>Register Produk Hukum</strong> mencatat Perdes/Keputusan BPD beserta riwayat pembahasannya dan berkas dokumennya (dapat dicetak), serta tombol <strong>Laporan Kinerja</strong> — rekap tahunan pelaksanaan tugas BPD (aspirasi, rapat, produk hukum, temuan pengawasan) siap cetak sebagai pertanggungjawaban publik.</li>
                        <li><strong>Buku Administrasi</strong> menyusun buku administrasi BPD (agenda, ekspedisi, keputusan, kegiatan, anggota, <strong>Keputusan Musyawarah Desa</strong>, <strong>Keputusan Musrenbangdes</strong>, dan <strong>Register Pengawasan &amp; Tindak Lanjut</strong>) secara otomatis dari data yang sudah dicatat di modul lain — siap cetak, tidak perlu diisi ulang manual.</li>
                        <li>Mencatat/mengubah/menghapus pada modul ini dibatasi untuk pengurus inti; staf lain dan Pemerintah Desa hanya dapat melihat (bagian dari transparansi kelembagaan).</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s5b">
                    <i class="bi bi-boxes me-2"></i>Inventaris, Keuangan BPD &amp; Buku Tamu
                </button>
            </h2>
            <div id="s5b" class="accordion-collapse collapse" data-bs-parent="#panduanStaf">
                <div class="accordion-body small">
                    <ol class="mb-2">
                        <li>Buka menu <strong>Inventaris BPD</strong>, <strong>Keuangan BPD</strong>, atau <strong>Buku Tamu</strong> di grup "Produk Hukum & Administrasi".</li>
                        <li>Tekan <strong>Tambah</strong> untuk mencatat data baru lewat jendela pop-up — tidak perlu pindah halaman.</li>
                        <li>Gunakan ikon pensil untuk mengubah dan ikon tempat sampah untuk menghapus data yang sudah tercatat.</li>
                        <li>Tekan <strong>Cetak</strong> untuk mendapatkan lembar buku resmi siap tanda tangan Ketua BPD.</li>
                    </ol>
                    <ul class="mb-0">
                        <li><strong>Inventaris BPD</strong>: barang/aset milik BPD sendiri (bukan aset desa — itu ada di Monitoring APBDes) beserta asal perolehan dan riwayat penghapusannya.</li>
                        <li><strong>Keuangan BPD</strong>: kas operasional BPD sendiri (tunjangan, ATK, konsumsi rapat) — terpisah dari APBDes desa; total penerimaan dan pengeluaran dihitung otomatis per tahun.</li>
                        <li><strong>Buku Tamu</strong>: catatan kunjungan tamu ke Sekretariat BPD; kolom tanda tangan sengaja dikosongkan saat cetak untuk diisi tamu langsung.</li>
                        <li>Ketiganya dapat dilihat semua staf, tetapi mencatat/mengubah/menghapus khusus pengurus inti.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s5c">
                    <i class="bi bi-newspaper me-2"></i>Artikel &amp; Pengumuman
                </button>
            </h2>
            <div id="s5c" class="accordion-collapse collapse" data-bs-parent="#panduanStaf">
                <div class="accordion-body small">
                    <ol class="mb-2">
                        <li>Buka menu <strong>Artikel</strong>, lalu tekan <strong>Tambah Artikel</strong> (khusus pengurus inti).</li>
                        <li>Tulis judul, ringkasan singkat (opsional), dan isi artikel memakai Markdown (<code>**tebal**</code>, <code># Judul</code>, <code>- daftar</code>, dan sebagainya).</li>
                        <li>Unggah gambar sampul bila perlu — opsional, tapi akan tampil di kartu artikel pada halaman publik.</li>
                        <li>Pilih status <strong>Draf</strong> untuk menyiapkan tulisan dulu, atau <strong>Terbit</strong> agar langsung tampil ke warga; tanggal terbit juga bisa dijadwalkan ke masa depan.</li>
                        <li>Artikel berstatus Terbit otomatis muncul di beranda dan halaman "Artikel" publik — tidak perlu langkah tambahan.</li>
                    </ol>
                    <p class="mb-0 text-muted">Semua staf yang masuk dapat melihat daftar artikel (termasuk draf), tetapi menulis/mengubah/menghapus hanya bisa dilakukan pengurus inti.</p>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s6">
                    <i class="bi bi-signpost-split me-2"></i>Partisipasi Masyarakat
                </button>
            </h2>
            <div id="s6" class="accordion-collapse collapse" data-bs-parent="#panduanStaf">
                <div class="accordion-body small">
                    <ul class="mb-0">
                        <li><strong>Usulan Pembangunan</strong>: usulan warga dari halaman publik ditriase di sini (ubah status) oleh staf BPD mana pun; Pemerintah Desa hanya melihat.</li>
                        <li><strong>Survei</strong> (khusus pengurus inti): buat survei kebutuhan/kepuasan warga, lihat hasilnya secara agregat, dan tutup survei saat sudah cukup respons.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s7">
                    <i class="bi bi-diagram-3 me-2"></i>Kelembagaan
                </button>
            </h2>
            <div id="s7" class="accordion-collapse collapse" data-bs-parent="#panduanStaf">
                <div class="accordion-body small">
                    <ul class="mb-0">
                        <li><strong>Struktur Organisasi</strong> menampilkan bagan kepengurusan; perubahan bagan dan data pengurus/bidang dikelola pengurus inti.</li>
                        <li>Saat masa kepengurusan berganti, tekan <strong>Arsipkan &amp; Mulai Baru</strong> untuk menutup periode lama dan memulai periode baru. Susunan lama tetap tersimpan sebagai arsip (hanya baca) dan tetap bisa dilihat publik.</li>
                        <li>Pada daftar "Periode Sebelumnya", tekan <strong>Serah Terima</strong> untuk mencetak Berita Acara Serah Terima Arsip BPD — nama Ketua lama/baru dan rincian jumlah arsip (surat, produk hukum, Keputusan BPD, rapat) terisi otomatis, tinggal ditandatangani kedua pihak.</li>
                        <li><strong>Akun Pengguna</strong> (khusus Ketua BPD & Superadmin): membuat, mengubah, dan menghapus akun staf BPD.</li>
                    </ul>
                </div>
            </div>
        </div>

        @if (auth()->user()->isSuperadmin())
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s8">
                        <i class="bi bi-gear me-2"></i>Sistem (khusus Superadmin)
                    </button>
                </h2>
                <div id="s8" class="accordion-collapse collapse" data-bs-parent="#panduanStaf">
                    <div class="accordion-body small">
                        <ul class="mb-0">
                            <li><strong>Pengaturan Sistem</strong>: identitas desa, logo/favicon, tampilan, dan stempel digital untuk dokumen cetak.</li>
                            <li><strong>Keamanan & Audit</strong>: skor pemeriksaan keamanan, jejak audit aktivitas, dan akun yang terkunci karena gagal masuk berulang.</li>
                            <li><strong>Cadangan Data</strong>: buat dan unduh cadangan basis data secara manual, selain cadangan otomatis harian.</li>
                            <li>
                                <strong>Lisensi BPD Digital</strong>: tanpa lisensi, aplikasi tetap berfungsi penuh —
                                hanya satu pita iklan kecil Desanta yang tampil di halaman staf. Mengaktivasi lisensi
                                menghentikannya.
                                <ul class="mt-1 mb-0">
                                    <li><strong>Tidak tahu Kode Desa?</strong> Ketik nama desa Anda di kotak "Tidak Tahu Kode Desa?" (misal "Bojanegara") — karena banyak desa namanya sama, akan muncul beberapa pilihan lengkap dengan kecamatan/kabupaten/provinsinya; pilih yang sesuai dan Kode Desa terisi otomatis.</li>
                                    <li>Isi (atau cocokkan) Kode Desa, lalu tekan <strong>Aktivasi</strong>. Bayar sesuai paket (sekali beli seumur hidup, atau berlangganan 1 tahun) lewat Lynk.id untuk aktif otomatis, atau transfer manual ke rekening yang tercantum lalu konfirmasi ke Desanta.</li>
                                    <li>Harga dan info kontak di halaman ini mengikuti Desanta dan bisa tertinggal sampai 1 jam. Baru saja mengubahnya di Desanta? Tekan tombol <strong>Sinkron Sekarang</strong> untuk langsung memperbarui tanpa menunggu.</li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s9">
                    <i class="bi bi-person-circle me-2"></i>Profil Saya
                </button>
            </h2>
            <div id="s9" class="accordion-collapse collapse" data-bs-parent="#panduanStaf">
                <div class="accordion-body small">
                    Ubah nama, foto, dan kata sandi lewat menu <strong>Profil Saya</strong> di pojok kanan atas. Kata
                    sandi wajib diganti berkala bila aplikasi memintanya saat masuk.
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
