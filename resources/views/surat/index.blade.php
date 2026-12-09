@extends('layouts.app')

@section('title', 'Arsip Surat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Arsip Surat Masuk &amp; Keluar</h1>
        <p class="text-muted small mb-0">Catatan surat beserta berkas scan-nya. Buku Agenda dan Buku Ekspedisi dicetak dari data ini.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-journal-text me-1"></i>Buku Administrasi</a>
        @if ($bolehKelola)
            <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#formSurat"><i class="bi bi-plus-lg me-1"></i>Catat Surat</button>
        @endif
    </div>
</div>

@if ($bolehKelola)
    <div class="collapse {{ $errors->any() ? 'show' : '' }} mb-4" id="formSurat">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">Catat Surat Baru</h2>
            <form method="POST" action="{{ route('surat.store') }}" enctype="multipart/form-data" class="row g-2">
                @csrf
                @include('surat._form', ['surat' => null])
                <div class="col-12">
                    <label class="form-label small mb-1">Berkas surat <span class="text-muted">(scan/foto/PDF, boleh lebih dari satu halaman, maks 10 MB per berkas)</span></label>
                    <input type="file" name="berkas[]" class="form-control form-control-sm" multiple accept="image/jpeg,image/png,image/webp,application/pdf">
                    @error('berkas')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                </div>
                @if ($errors->any())
                    <div class="col-12 text-danger small">{{ $errors->first() }}</div>
                @endif
                <div class="col-12"><button class="btn btn-sm btn-primary">Simpan Surat</button></div>
            </form>
        </div>
    </div>
@endif

<form method="GET" class="stat-card mb-3 row g-2 align-items-end">
    <div class="col-sm-2">
        <label class="form-label small mb-1">Tahun</label>
        <select name="tahun" class="form-select form-select-sm" data-kirim-otomatis>
            <option value="">Semua</option>
            @foreach ($tahunTersedia as $t)
                <option value="{{ $t }}" @selected($tahun === $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-3">
        <label class="form-label small mb-1">Jenis</label>
        <select name="arah" class="form-select form-select-sm" data-kirim-otomatis>
            <option value="">Masuk &amp; keluar</option>
            @foreach (\App\Models\Surat::ARAH as $nilai => $label)
                <option value="{{ $nilai }}" @selected($arah === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-5">
        <label class="form-label small mb-1">Cari (nomor, perihal, asal/tujuan)</label>
        <input type="search" name="q" value="{{ $cari }}" class="form-control form-control-sm" maxlength="100">
    </div>
    <div class="col-sm-2"><button class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-search me-1"></i>Cari</button></div>
</form>

<div class="stat-card p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Nomor</th>
                    <th>Perihal</th>
                    <th>Dari / Kepada</th>
                    <th class="text-center">Berkas</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($surat as $item)
                    <tr data-tautan="{{ route('surat.show', $item) }}" class="cursor-pointer" style="cursor:pointer">
                        <td class="small text-nowrap">{{ $item->tanggal_surat->translatedFormat('d M Y') }}</td>
                        <td><span class="badge {{ $item->arah === 'masuk' ? 'bg-primary-subtle text-primary' : 'bg-secondary-subtle text-secondary-emphasis' }}">{{ $item->labelArah() }}</span></td>
                        <td class="small">{{ $item->nomor_surat }}</td>
                        <td class="small fw-semibold"><a href="{{ route('surat.show', $item) }}" class="text-decoration-none">{{ $item->perihal }}</a></td>
                        <td class="small">{{ $item->asal_tujuan }}</td>
                        <td class="text-center small">
                            @if ($item->jumlahBerkas() > 0)
                                <i class="bi bi-paperclip"></i> {{ $item->jumlahBerkas() }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4 small">Belum ada surat yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $surat->links() }}</div>
@endsection
