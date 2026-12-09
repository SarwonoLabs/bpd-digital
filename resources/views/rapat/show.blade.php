@extends('layouts.app')

@section('title', $rapat->judul)

@section('content')
<div class="mb-3">
    <a href="{{ route('rapat.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali ke daftar</a>
</div>

<div class="stat-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
        <div>
            <span class="badge bg-secondary-subtle text-secondary-emphasis mb-2">{{ $rapat->labelJenis() }}</span>
            <h1 class="h5 fw-bold mb-0">{{ $rapat->judul }}</h1>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="status-badge status-{{ $rapat->status }}">{{ $rapat->labelStatus() }}</span>
            <a href="{{ route('rapat.daftar-hadir', $rapat) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer me-1"></i>Daftar Hadir</a>
            <a href="{{ route('rapat.laporan', $rapat) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark-text me-1"></i>Laporan</a>
            @if ($bolehKelola && $rapat->dipublikasikan)
                <span class="badge bg-success-subtle text-success"><i class="bi bi-globe me-1"></i>Dipublikasikan</span>
            @endif
            @if ($bolehKelola && $rapat->bolehDipublikasikan())
                <form method="POST" action="{{ route('rapat.publikasi', $rapat) }}" data-konfirmasi="{{ $rapat->dipublikasikan ? 'Cabut publikasi hasil musyawarah ini dari halaman publik?' : 'Publikasikan hasil musyawarah ini ke halaman publik?' }}">
                    @csrf
                    <button type="submit" class="btn btn-sm {{ $rapat->dipublikasikan ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                        <i class="bi {{ $rapat->dipublikasikan ? 'bi-eye-slash' : 'bi-globe' }} me-1"></i>{{ $rapat->dipublikasikan ? 'Cabut Publikasi' : 'Publikasikan' }}
                    </button>
                </form>
            @endif
            @if ($bolehKelola && $rapat->status !== 'dibatalkan')
                <a href="{{ route('rapat.edit', $rapat) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('rapat.destroy', $rapat) }}" data-konfirmasi="Batalkan rapat ini? Arsipnya tetap tersimpan.">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle"></i></button>
                </form>
            @endif
        </div>
    </div>

    <dl class="row small mb-0 mt-3">
        <dt class="col-sm-2 text-muted fw-normal">Tanggal</dt>
        <dd class="col-sm-4">{{ $rapat->tanggal->translatedFormat('d F Y') }}</dd>
        <dt class="col-sm-2 text-muted fw-normal">Waktu</dt>
        <dd class="col-sm-4">
            {{ \Illuminate\Support\Carbon::parse($rapat->waktu_mulai)->format('H:i') }}
            @if ($rapat->waktu_selesai) – {{ \Illuminate\Support\Carbon::parse($rapat->waktu_selesai)->format('H:i') }}@endif WIB
        </dd>
        <dt class="col-sm-2 text-muted fw-normal">Lokasi</dt>
        <dd class="col-sm-4">{{ $rapat->lokasi }}</dd>
        @if ($rapat->penyelenggara)
            <dt class="col-sm-2 text-muted fw-normal">Penyelenggara</dt>
            <dd class="col-sm-4">{{ $rapat->penyelenggara }}</dd>
        @endif
        <dt class="col-sm-2 text-muted fw-normal">Dibuat Oleh</dt>
        <dd class="col-sm-4">{{ $rapat->dibuatOleh->name ?? '—' }}</dd>
        @if ($rapat->surat->isNotEmpty())
            <dt class="col-sm-2 text-muted fw-normal">Surat terkait</dt>
            <dd class="col-sm-10">
                @foreach ($rapat->surat as $s)
                    <a href="{{ route('surat.show', $s) }}" class="d-block"><i class="bi bi-envelope-paper me-1"></i>{{ $s->nomor_surat }} — {{ $s->perihal }}</a>
                @endforeach
            </dd>
        @endif
    </dl>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="stat-card mb-4">
            <h2 class="h6 fw-bold mb-3">Agenda</h2>
            <p class="mb-0" style="white-space: pre-line">{{ $rapat->agenda }}</p>
        </div>

        <div class="stat-card mb-4">
            <h2 class="h6 fw-bold mb-3">Bahan &amp; Lampiran</h2>
            @forelse ($rapat->bahan as $bahan)
                <a href="{{ route('rapat.bahan.unduh', [$rapat, $bahan]) }}" class="d-flex justify-content-between align-items-center py-2 border-bottom text-decoration-none text-body">
                    <span class="small"><i class="bi bi-paperclip me-1"></i>{{ $bahan->nama }} <span class="badge bg-secondary-subtle text-secondary-emphasis ms-1">{{ $bahan->labelKategori() }}</span></span>
                    <span class="small text-muted">{{ $bahan->diunggahOleh->name ?? '—' }} &middot; {{ $bahan->created_at->translatedFormat('d M Y') }}</span>
                </a>
            @empty
                <p class="text-muted small mb-0">Belum ada bahan atau lampiran.</p>
            @endforelse

            @if ($bolehKelola)
                <form method="POST" action="{{ route('rapat.bahan.simpan', $rapat) }}" enctype="multipart/form-data" class="row g-2 mt-3">
                    @csrf
                    <div class="col-sm-4">
                        <input type="text" name="nama" class="form-control form-control-sm" placeholder="Nama berkas" required maxlength="150">
                    </div>
                    <div class="col-sm-3">
                        <select name="kategori" class="form-select form-select-sm">
                            @foreach (\App\Models\RapatBahan::KATEGORI as $nilai => $label)
                                <option value="{{ $nilai }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-3">
                        <input type="file" name="berkas" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,application/pdf" required>
                    </div>
                    <div class="col-sm-2">
                        <button type="submit" class="btn btn-sm btn-outline-primary w-100">Unggah</button>
                    </div>
                </form>
            @endif
        </div>

        <div class="stat-card mb-4">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-images me-1"></i>Dokumentasi Foto <span class="text-muted fw-normal">({{ $rapat->dokumentasi->count() }})</span></h2>

            @if ($rapat->dokumentasi->isNotEmpty())
                <div class="row g-2 mb-3">
                    @foreach ($rapat->dokumentasi as $foto)
                        <div class="col-6 col-md-4">
                            <div class="border rounded-3 overflow-hidden h-100 d-flex flex-column">
                                <a href="{{ route('rapat.dokumentasi.foto', [$rapat, $foto]) }}" target="_blank" rel="noopener">
                                    <img src="{{ route('rapat.dokumentasi.foto', [$rapat, $foto]) }}" alt="{{ $foto->keterangan ?: 'Dokumentasi kegiatan' }}" loading="lazy" class="w-100" style="aspect-ratio:4/3;object-fit:cover">
                                </a>
                                <div class="p-2 small flex-grow-1">
                                    @if ($bolehKelola)
                                        <form method="POST" action="{{ route('rapat.dokumentasi.ubah', [$rapat, $foto]) }}" class="d-flex gap-1">
                                            @csrf @method('PUT')
                                            <input type="text" name="keterangan" value="{{ $foto->keterangan }}" maxlength="255" placeholder="Keterangan foto" class="form-control form-control-sm">
                                            <button class="btn btn-sm btn-outline-secondary" aria-label="Simpan keterangan"><i class="bi bi-check-lg"></i></button>
                                        </form>
                                        <form method="POST" action="{{ route('rapat.dokumentasi.hapus', [$rapat, $foto]) }}" data-konfirmasi="Hapus foto ini?" class="mt-1 text-end">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash me-1"></i>Hapus</button>
                                        </form>
                                    @else
                                        {{ $foto->keterangan }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-muted small">Belum ada foto dokumentasi.</p>
            @endif

            @if ($bolehKelola)
                <form method="POST" action="{{ route('rapat.dokumentasi.simpan', $rapat) }}" enctype="multipart/form-data" class="row g-2">
                    @csrf
                    <div class="col-sm-6">
                        <input type="file" name="foto[]" class="form-control form-control-sm" multiple required accept="image/jpeg,image/png,image/webp">
                    </div>
                    <div class="col-sm-4">
                        <input type="text" name="keterangan" class="form-control form-control-sm" maxlength="255" placeholder="Keterangan (opsional, untuk semua foto)">
                    </div>
                    <div class="col-sm-2">
                        <button type="submit" class="btn btn-sm btn-outline-primary w-100">Unggah</button>
                    </div>
                    @error('foto')<div class="col-12 text-danger small">{{ $message }}</div>@enderror
                </form>
                <div class="form-text">Boleh memilih beberapa foto sekaligus (JPG/PNG/WebP, maks 8 MB per foto).</div>
            @endif
        </div>

        <div class="stat-card mb-4">
            <h2 class="h6 fw-bold mb-3">Notulen & Berita Acara</h2>

            @if ($rapat->notulen)
                <p class="small mb-2" style="white-space: pre-line">{{ $rapat->notulen }}</p>
            @else
                <p class="text-muted small mb-2">Notulen belum diisi.</p>
            @endif

            @if ($rapat->berita_acara_path)
                <a href="{{ route('rapat.berita-acara', $rapat) }}" class="small d-inline-block mb-3">
                    <i class="bi bi-file-earmark-text me-1"></i>Unduh Berita Acara
                </a>
            @endif

            @if ($bolehKelola)
                <hr>
                <form method="POST" action="{{ route('rapat.notulen', $rapat) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-2">
                        <label class="form-label small">Notulen</label>
                        <textarea name="notulen" class="form-control form-control-sm" rows="4" required maxlength="10000">{{ old('notulen', $rapat->notulen) }}</textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Berita Acara <span class="text-muted">(opsional, gambar/PDF)</span></label>
                        <input type="file" name="berita_acara" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp,application/pdf">
                    </div>
                    @if ($rapat->status !== 'selesai')
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="tandai_selesai" value="1" id="tandaiSelesai">
                            <label class="form-check-label small" for="tandaiSelesai">Tandai rapat ini selesai</label>
                        </div>
                    @endif
                    <button type="submit" class="btn btn-sm btn-primary">Simpan Notulen</button>
                </form>
            @endif
        </div>

        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Keputusan & Kesepakatan</h2>
            @forelse ($rapat->keputusan as $keputusan)
                <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-bottom">
                    <p class="small mb-0">{{ $keputusan->urutan }}. {{ $keputusan->isi }}</p>
                    @if ($bolehKelola)
                        <form method="POST" action="{{ route('rapat.keputusan.hapus', [$rapat, $keputusan]) }}" data-konfirmasi="Hapus keputusan ini?">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash"></i></button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada keputusan yang dicatat.</p>
            @endforelse

            @if ($bolehKelola)
                <form method="POST" action="{{ route('rapat.keputusan.simpan', $rapat) }}" class="d-flex gap-2 mt-3">
                    @csrf
                    <input type="text" name="isi" class="form-control form-control-sm" placeholder="Tulis keputusan/kesepakatan..." required maxlength="2000">
                    <button type="submit" class="btn btn-sm btn-outline-primary flex-shrink-0">Tambah</button>
                </form>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Peserta & Kehadiran</h2>
            @forelse ($rapat->peserta as $peserta)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div>
                        <div class="small fw-semibold">{{ $peserta->namaTampil() }}</div>
                        <div class="small text-muted">
                            {{ $peserta->keteranganTampil() ?? '—' }}
                            @if ($peserta->kontak_eksternal)
                                &middot; {{ $peserta->kontak_eksternal }}
                            @endif
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        @if ($bolehKelola || $peserta->user_id === auth()->id())
                            <form method="POST" action="{{ route('rapat.hadir', [$rapat, $peserta]) }}">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $peserta->hadir ? 'btn-success' : 'btn-outline-secondary' }}">
                                    <i class="bi {{ $peserta->hadir ? 'bi-check-lg' : 'bi-dash' }}"></i>
                                </button>
                            </form>
                        @else
                            <span class="badge {{ $peserta->hadir ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                {{ $peserta->hadir ? 'Hadir' : 'Belum' }}
                            </span>
                        @endif
                        @if ($bolehKelola)
                            <form method="POST" action="{{ route('rapat.peserta.hapus', [$rapat, $peserta]) }}" data-konfirmasi="Hapus peserta ini?">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-x-lg"></i></button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">Belum ada peserta diundang.</p>
            @endforelse

            @if ($bolehKelola)
                <form method="POST" action="{{ route('rapat.peserta.tambah', $rapat) }}" class="mt-3">
                    @csrf
                    @include('rapat._pilih-anggota', ['anggotaBagan' => $anggotaBagan, 'id' => 'tambah'])
                    <label class="form-label small">Tambah Peserta Luar</label>
                    <textarea name="eksternal" class="form-control form-control-sm mb-2" rows="2" placeholder="Satu nama per baris"></textarea>
                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">Tambahkan</button>
                </form>
            @endif
        </div>
    </div>
</div>

<div class="stat-card mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Tindak Lanjut</h2>
    </div>

    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Deskripsi</th>
                    <th>Penanggung Jawab</th>
                    <th>Tenggat</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rapat->tindakLanjut as $item)
                    <tr>
                        <td class="small">{{ $item->deskripsi }}</td>
                        <td class="small">
                            {{ $item->namaPenanggungJawab() }}
                            @if ($item->penanggung_jawab_keterangan)
                                <div class="text-muted">{{ $item->penanggung_jawab_keterangan }}</div>
                            @endif
                        </td>
                        <td class="small {{ $item->terlambat() ? 'text-danger fw-semibold' : '' }}">
                            {{ $item->tenggat?->translatedFormat('d M Y') ?? '—' }}
                        </td>
                        <td><span class="status-badge status-{{ $item->status }}">{{ $item->labelStatus() }}</span></td>
                        <td>
                            @if ($item->bolehDiubahOleh(auth()->user()) && $item->status !== 'selesai')
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">Ubah</button>
                                    <ul class="dropdown-menu dropdown-menu-end p-2" style="min-width: 260px;">
                                        @foreach (\App\Models\RapatTindakLanjut::STATUS as $value => $label)
                                            @if ($value !== $item->status)
                                                <li>
                                                    <form method="POST" action="{{ route('rapat.tindak-lanjut.status', [$rapat, $item]) }}">
                                                        @csrf @method('PUT')
                                                        <input type="hidden" name="status" value="{{ $value }}">
                                                        @if ($value === 'selesai')
                                                            <input type="text" name="catatan_selesai" class="form-control form-control-sm mb-1" placeholder="Catatan penyelesaian (opsional)">
                                                        @endif
                                                        <button type="submit" class="dropdown-item small px-2 py-1 rounded">{{ $label }}</button>
                                                    </form>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3 small">Belum ada tindak lanjut.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($bolehKelola)
        <form method="POST" action="{{ route('rapat.tindak-lanjut.simpan', $rapat) }}" class="row g-2 mt-3">
            @csrf
            <div class="col-md-4">
                <input type="text" name="deskripsi" class="form-control form-control-sm" placeholder="Deskripsi tindak lanjut" required maxlength="500">
            </div>
            <div class="col-md-3">
                <select name="keputusan_id" class="form-select form-select-sm">
                    <option value="">— Tanpa keputusan terkait —</option>
                    @foreach ($rapat->keputusan as $keputusan)
                        <option value="{{ $keputusan->id }}">{{ \Illuminate\Support\Str::limit($keputusan->isi, 40) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="pj" class="form-select form-select-sm" required data-tampil-jika="lain" data-target="#pjLain">
                    <option value="">Penanggung jawab</option>
                    @if ($anggotaBagan->isNotEmpty())
                        <optgroup label="Anggota &amp; pengurus BPD">
                            @foreach ($anggotaBagan as $kotak)
                                <option value="s{{ $kotak->id }}">{{ $kotak->nama }} — {{ $kotak->jabatan }}</option>
                            @endforeach
                        </optgroup>
                    @endif
                    <option value="lain">Lainnya (tokoh masyarakat, dll.)…</option>
                </select>
                <div id="pjLain" class="d-none mt-1">
                    <input type="text" name="pj_nama" class="form-control form-control-sm mb-1" maxlength="150" placeholder="Nama penanggung jawab">
                    <input type="text" name="pj_keterangan" class="form-control form-control-sm" maxlength="150" placeholder="Jabatan / instansi (opsional)">
                </div>
            </div>
            <div class="col-md-1">
                <input type="date" name="tenggat" class="form-control form-control-sm" title="Tenggat">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-sm btn-outline-primary w-100">Tambah</button>
            </div>
        </form>
    @endif
</div>
@endsection
