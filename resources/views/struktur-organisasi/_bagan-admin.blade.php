{{-- Pengelolaan bagan struktur BPD (khusus pengurus inti). --}}
<div class="stat-card mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
            <h2 class="h5 fw-bold mb-1"><i class="bi bi-diagram-3 me-1"></i>Bagan Struktur BPD <span class="badge bg-success-subtle text-success align-middle">Periode {{ $periode->nama }} · berjalan</span></h2>
            <p class="text-muted small mb-0">
                Tampil di halaman publik. Jabatan bebas diketik dan jumlah kotak tiap baris tidak dibatasi,
                sesuai susunan BPD desa Anda.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('data-pengurus') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-printer me-1"></i>Cetak Data Pengurus
            </a>
            <a href="{{ route('publik.struktur') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-box-arrow-up-right me-1"></i>Lihat di halaman publik
            </a>
        </div>
    </div>

    <x-bagan-struktur :baris="$bagan" :periode="$periode" />

    <hr class="my-4">

    <h3 class="h6 fw-bold mb-2">Atur Kotak</h3>
    <p class="text-muted small">
        <strong>Baris</strong> = tingkat pada bagan (1 paling atas). <strong>Urutan</strong> = posisi dari kiri ke kanan dalam baris yang sama.
        Dua kotak biru dalam satu baris tengah (mis. Sekretaris &amp; Bendahara) otomatis diletakkan di kiri-kanan batang.
    </p>

    @foreach ($bagan as $nomorBaris => $kotakBaris)
        <div class="small text-muted fw-semibold mt-3 mb-1">Baris {{ $nomorBaris }}</div>
        @foreach ($kotakBaris as $k)
            <div class="border rounded-3 p-2 px-3 mb-2">
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <div class="text-break">
                        <span class="badge {{ $k->jenis === 'bidang' ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' }} me-1">{{ $k->jenis === 'bidang' ? 'Bidang' : 'Pengurus' }}</span>
                        @if ($k->fotoUrl())<img src="{{ $k->fotoUrl() }}" alt="" class="rounded-circle me-1" style="width:1.6rem;height:1.6rem;object-fit:cover">@endif
                        <span class="fw-semibold small">{{ $k->jabatan }}</span>
                        <span class="small text-muted">— {{ $k->nama }}</span>
                        @if ($k->no_hp || $k->alamat || $k->dusun)
                            <div class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $k->no_hp ?: '—' }} <span class="mx-1">·</span><i class="bi bi-pin-map me-1"></i>{{ $k->dusun ?: '—' }} <span class="mx-1">·</span><i class="bi bi-geo-alt me-1"></i>{{ $k->alamat ?: '—' }}</div>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <a href="{{ route('bagan-struktur.biodata', $k) }}" class="btn btn-sm btn-link p-0 {{ $k->biodataLengkap() ? 'text-success' : 'text-warning' }}" title="{{ $k->biodataLengkap() ? 'Biodata lengkap' : 'Biodata belum lengkap' }}" aria-label="Biodata"><i class="bi bi-person-vcard"></i></a>
                        <button type="button" class="btn btn-sm btn-link p-0" data-bs-toggle="collapse" data-bs-target="#editKotak{{ $k->id }}" aria-label="Ubah kotak"><i class="bi bi-pencil-square"></i></button>
                        <form method="POST" action="{{ route('bagan-struktur.destroy', $k) }}" data-konfirmasi="Hapus kotak ini dari bagan?">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-link text-danger p-0" aria-label="Hapus kotak"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
                <div class="collapse" id="editKotak{{ $k->id }}">
                    <form method="POST" action="{{ route('bagan-struktur.update', $k) }}" enctype="multipart/form-data" class="row g-2 mt-2">
                        @csrf @method('PUT')
                        @include('struktur-organisasi._bagan-medan', ['k' => $k])
                        <div class="col-12"><button class="btn btn-sm btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan</button></div>
                    </form>
                </div>
            </div>
        @endforeach
    @endforeach

    <h3 class="h6 fw-bold mt-4 mb-2">Tambah Kotak</h3>
    <form method="POST" action="{{ route('bagan-struktur.store') }}" enctype="multipart/form-data" class="row g-2">
        @csrf
        @include('struktur-organisasi._bagan-medan', ['k' => null])
        <div class="col-12"><button class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg me-1"></i>Tambah ke Bagan</button></div>
    </form>
    @if ($errors->hasAny(['jabatan', 'nama', 'baris', 'urutan', 'jenis', 'foto', 'berkas', 'alamat', 'dusun', 'no_hp']))
        <div class="text-danger small mt-2">{{ $errors->first() }}</div>
    @endif

    <h3 class="h6 fw-bold mt-4 mb-2">Pengaturan Bagan</h3>
    <form method="POST" action="{{ route('bagan-struktur.pengaturan') }}" class="row g-2 align-items-center">
        @csrf @method('PUT')
        <div class="col-sm-4">
            <label class="form-label small mb-1" for="periode">Nama periode berjalan</label>
            <input type="text" id="periode" name="periode" class="form-control form-control-sm" maxlength="50" placeholder="Contoh: 2026 - 2034" value="{{ old('periode', $periode->nama) }}" required>
        </div>
        <div class="col-sm-5 pt-sm-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" name="tombol_cetak" id="tombol_cetak" value="1" @checked(setting('struktur.tombol_cetak', '1') === '1')>
                <label class="form-check-label small" for="tombol_cetak">Tampilkan tombol Cetak di halaman publik</label>
            </div>
        </div>
        <div class="col-sm-3 pt-sm-4"><button class="btn btn-sm btn-outline-primary">Simpan Pengaturan</button></div>
    </form>
</div>

<div class="stat-card mb-4">
    <h2 class="h5 fw-bold mb-1"><i class="bi bi-archive me-1"></i>Arsip Kepengurusan</h2>
    <p class="text-muted small">
        Saat kepengurusan berganti, arsipkan periode ini. Susunannya tetap tersimpan dan bisa dilihat publik
        sebagai periode sebelumnya (hanya baca), lalu bagan baru dimulai untuk periode berikutnya.
    </p>

    <form method="POST" action="{{ route('bagan-struktur.arsipkan') }}" class="row g-2 align-items-end mb-3"
          data-konfirmasi="Arsipkan periode {{ $periode->nama }} dan mulai periode baru? Susunan lama tidak dapat diubah lagi setelah diarsipkan.">
        @csrf
        <div class="col-sm-4">
            <label class="form-label small mb-1" for="nama_baru">Nama periode baru</label>
            <input type="text" name="nama_baru" id="nama_baru" class="form-control form-control-sm @error('nama_baru') is-invalid @enderror" maxlength="50" required placeholder="Contoh: 2034 - 2042" value="{{ old('nama_baru') }}">
            @error('nama_baru')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-sm-5">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="salin_susunan" id="salin_susunan" value="1" checked>
                <label class="form-check-label small" for="salin_susunan">Salin susunan jabatan (nama &amp; foto dikosongkan untuk diisi)</label>
            </div>
        </div>
        <div class="col-sm-3"><button class="btn btn-sm btn-warning"><i class="bi bi-archive me-1"></i>Arsipkan &amp; Mulai Baru</button></div>
    </form>

    <h3 class="h6 fw-bold mb-2">Periode Sebelumnya</h3>
    @forelse ($arsip as $a)
        <div class="border rounded-3 p-2 px-3 mb-2 d-flex justify-content-between align-items-center gap-2 flex-wrap">
            <div>
                <span class="fw-semibold small">Periode {{ $a->nama }}</span>
                <span class="small text-muted">· {{ $a->kotak_count }} kotak · diarsipkan {{ $a->diarsipkan_pada?->translatedFormat('d M Y') }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('publik.struktur.arsip', $a) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">Lihat</a>
                <a href="{{ route('struktur-organisasi.serah-terima', $a) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-text me-1"></i>Serah Terima</a>
                <form method="POST" action="{{ route('bagan-struktur.arsip.hapus', $a) }}" data-konfirmasi="Hapus arsip periode {{ $a->nama }} beserta fotonya? Tidak dapat dikembalikan.">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" aria-label="Hapus arsip"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-muted small mb-0">Belum ada periode yang diarsipkan.</p>
    @endforelse
</div>
