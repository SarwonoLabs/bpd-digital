@extends('layouts.publik')

@section('title', 'Panduan Penggunaan')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h1 class="h4 fw-bold mb-1">Panduan Penggunaan untuk Warga</h1>
        <p class="text-muted small mb-0">
            Cara memakai layanan BPD Digital Desa {{ setting('identitas.nama_desa') }} — mengajukan aspirasi,
            memantau usulan pembangunan, dan mengikuti musyawarah desa.
        </p>
    </div>

    <div class="accordion" id="panduanPublik">
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#p1">
                    <i class="bi bi-send me-2"></i>Mengajukan Aspirasi atau Pengaduan
                </button>
            </h2>
            <div id="p1" class="accordion-collapse collapse show" data-bs-parent="#panduanPublik">
                <div class="accordion-body small">
                    <ol class="mb-2">
                        <li>Buka menu <strong>Ajukan Aspirasi</strong> di bagian atas halaman, atau kunjungi langsung
                            <a href="{{ route('publik.aspirasi.ajukan') }}">{{ route('publik.aspirasi.ajukan') }}</a>.</li>
                        <li>Isi nama, kontak (nomor HP/WhatsApp aktif), dan uraian aspirasi atau pengaduan Anda
                            selengkap mungkin. Foto pendukung boleh dilampirkan bila ada.</li>
                        <li>Setelah dikirim, Anda akan mendapatkan <strong>nomor tiket</strong> — simpan nomor ini,
                            karena dipakai untuk melacak status aspirasi Anda nanti.</li>
                        <li>Aspirasi akan diperiksa dan ditindaklanjuti oleh pengurus BPD. Prosesnya: diterima →
                            diverifikasi → dibahas → disalurkan → ditindaklanjuti → selesai.</li>
                    </ol>
                    <p class="text-muted mb-0">Tidak perlu membuat akun atau masuk (login) untuk mengajukan aspirasi.</p>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p2">
                    <i class="bi bi-search me-2"></i>Mengecek Status Aspirasi
                </button>
            </h2>
            <div id="p2" class="accordion-collapse collapse" data-bs-parent="#panduanPublik">
                <div class="accordion-body small">
                    <ol class="mb-0">
                        <li>Buka menu <strong>Cek Status Aspirasi</strong> atau kunjungi
                            <a href="{{ route('publik.aspirasi.cek-status') }}">{{ route('publik.aspirasi.cek-status') }}</a>.</li>
                        <li>Masukkan nomor tiket yang Anda terima saat mengajukan aspirasi.</li>
                        <li>Halaman akan menampilkan status terkini beserta riwayat tindak lanjutnya.</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p3">
                    <i class="bi bi-signpost-split me-2"></i>Mengusulkan Prioritas Pembangunan
                </button>
            </h2>
            <div id="p3" class="accordion-collapse collapse" data-bs-parent="#panduanPublik">
                <div class="accordion-body small">
                    <ol class="mb-2">
                        <li>Buka menu <strong>Partisipasi</strong>, lalu pilih <strong>Usulan Pembangunan</strong>
                            (<a href="{{ route('publik.partisipasi.usulan') }}">{{ route('publik.partisipasi.usulan') }}</a>).</li>
                        <li>Isi formulir usulan: lokasi, jenis kegiatan, dan alasan pentingnya usulan tersebut.</li>
                        <li>Usulan akan ditriase oleh pengurus BPD; status dan rekapnya dapat dilihat bersama di halaman
                            <a href="{{ route('publik.partisipasi.rekap-usulan') }}">Rekap Usulan</a>.</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p4">
                    <i class="bi bi-clipboard-data me-2"></i>Mengisi Survei
                </button>
            </h2>
            <div id="p4" class="accordion-collapse collapse" data-bs-parent="#panduanPublik">
                <div class="accordion-body small">
                    Survei kebutuhan/kepuasan warga yang sedang dibuka dapat dilihat dan diisi di
                    <a href="{{ route('publik.partisipasi.survei') }}">{{ route('publik.partisipasi.survei') }}</a>
                    (menu Partisipasi → Survei). Survei yang sudah ditutup tidak dapat diisi lagi.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p5">
                    <i class="bi bi-people me-2"></i>Mengikuti Musyawarah Desa & Melihat Hasilnya
                </button>
            </h2>
            <div id="p5" class="accordion-collapse collapse" data-bs-parent="#panduanPublik">
                <div class="accordion-body small">
                    <ul class="mb-0">
                        <li>Jadwal musyawarah yang terbuka untuk warga, beserta pendaftaran kehadiran, ada di
                            <a href="{{ route('publik.partisipasi.musdes') }}">{{ route('publik.partisipasi.musdes') }}</a>.</li>
                        <li>Notulen dan keputusan dari musyawarah yang sudah dipublikasikan dapat dibaca di
                            <a href="{{ route('publik.partisipasi.hasil-musyawarah') }}">{{ route('publik.partisipasi.hasil-musyawarah') }}</a>.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#p6">
                    <i class="bi bi-diagram-3 me-2"></i>Melihat Struktur BPD
                </button>
            </h2>
            <div id="p6" class="accordion-collapse collapse" data-bs-parent="#panduanPublik">
                <div class="accordion-body small">
                    Susunan pimpinan dan bidang BPD periode berjalan maupun periode sebelumnya dapat dilihat di
                    <a href="{{ route('publik.struktur') }}">{{ route('publik.struktur') }}</a>.
                </div>
            </div>
        </div>
    </div>

    <p class="text-muted small mt-4 mb-0">
        Butuh bantuan lebih lanjut? Hubungi kami lewat kontak yang tercantum di bagian bawah halaman ini.
    </p>
</div>
@endsection
