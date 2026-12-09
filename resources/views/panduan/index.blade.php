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
                    <ul class="mb-0">
                        <li><strong>Daftar Rapat</strong> dan <strong>Kalender Rapat</strong> menampilkan agenda yang sudah dibuat. Pengurus inti (Ketua/Sekretaris/Anggota) dapat membuat rapat baru beserta bahan rapat.</li>
                        <li>Pada halaman detail rapat: tandai kehadiran peserta, tulis notulen, catat keputusan, dan buat tindak lanjut beserta status penyelesaiannya.</li>
                        <li>Dokumentasi foto kegiatan dapat diunggah pada halaman detail rapat, dan berita acara dapat dicetak dari sana juga.</li>
                        <li>Centang <strong>"Publikasikan"</strong> pada rapat (musyawarah desa) agar jadwal dan hasilnya dapat dilihat warga di halaman Partisipasi publik.</li>
                    </ul>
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
                    <ul class="mb-0">
                        <li><strong>Register Produk Hukum</strong> mencatat Perdes/Keputusan BPD beserta riwayat pembahasannya dan berkas dokumennya (dapat dicetak).</li>
                        <li><strong>Arsip Surat</strong> mencatat surat masuk/keluar lengkap dengan berkas lampirannya.</li>
                        <li><strong>Buku Administrasi</strong> menyusun lima buku administrasi BPD (agenda, ekspedisi, keputusan, kegiatan, anggota) secara otomatis dari data yang sudah dicatat di modul lain — siap cetak, tidak perlu diisi ulang manual.</li>
                        <li>Mencatat/mengubah/menghapus pada modul ini dibatasi untuk pengurus inti; staf lain dan Pemerintah Desa hanya dapat melihat (bagian dari transparansi kelembagaan).</li>
                    </ul>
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
