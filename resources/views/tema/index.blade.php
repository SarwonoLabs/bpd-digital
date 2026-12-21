@extends('layouts.app')

@section('title', 'Tema Tampilan Publik')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Tema Tampilan Publik</h1>
    <p class="text-muted small mb-0">
        Pilih tema tampilan untuk halaman publik BPD Digital. Tema lain akan tersedia seiring waktu.
    </p>
</div>

<div class="row g-4">
    @foreach ($daftar as $tema)
        <div class="col-12 col-md-6 col-lg-4">
            <div class="stat-card h-100 d-flex flex-column p-0 overflow-hidden">
                <div class="position-relative bg-light d-flex align-items-center justify-content-center" style="height:10rem;">
                    @if ($tema['punyaScreenshot'])
                        <img src="{{ route('tema.screenshot', $tema['slug']) }}" alt="Pratinjau tema {{ $tema['nama'] }}" class="w-100 h-100" style="object-fit:cover;">
                    @else
                        <i class="bi bi-image fs-1 text-muted"></i>
                    @endif

                    @if ($tema['slug'] === $aktifSlug)
                        <span class="badge bg-success position-absolute top-0 end-0 m-2"><i class="bi bi-check-lg me-1"></i>Aktif</span>
                    @endif
                </div>

                <div class="p-3 d-flex flex-column flex-grow-1">
                    <h2 class="h6 fw-bold mb-1">{{ $tema['nama'] }}</h2>
                    <p class="text-muted small flex-grow-1">{{ $tema['deskripsi'] ?: 'Tidak ada deskripsi.' }}</p>

                    <div class="d-flex gap-2">
                        @if ($tema['slug'] === $aktifSlug)
                            <button type="button" class="btn btn-sm btn-success flex-grow-1" disabled><i class="bi bi-check-lg me-1"></i>Aktif</button>
                        @else
                            <form method="POST" action="{{ route('tema.aktifkan', $tema['slug']) }}" class="flex-grow-1" data-konfirmasi="Aktifkan tema &quot;{{ $tema['nama'] }}&quot; untuk seluruh halaman publik?">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-star me-1"></i>Aktifkan</button>
                            </form>
                        @endif

                        <a href="{{ route('tema.pengaturan.edit', $tema['slug']) }}" class="btn btn-sm btn-outline-secondary" title="Pengaturan tema"><i class="bi bi-gear"></i></a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
