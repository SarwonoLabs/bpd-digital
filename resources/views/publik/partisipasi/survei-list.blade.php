@extends('layouts.publik')

@section('title', 'Survei Warga')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <h1 class="h4 fw-bold mb-1">Survei Kebutuhan & Kepuasan Warga</h1>
            <p class="text-muted small mb-4">Pendapat Anda membantu BPD menentukan prioritas kerja.</p>

            @forelse ($daftarSurvei as $survei)
                <a href="{{ route('publik.partisipasi.survei.isi', $survei) }}" class="card border-0 shadow-sm mb-3 text-decoration-none text-body">
                    <div class="card-body p-4 d-flex justify-content-between align-items-start gap-2 flex-wrap">
                        <div>
                            <span class="badge bg-secondary-subtle text-secondary-emphasis mb-2">{{ $survei->labelJenis() }}</span>
                            <h2 class="h6 fw-bold mb-1">{{ $survei->judul }}</h2>
                            @if ($survei->deskripsi)
                                <p class="text-muted small mb-0">{{ \Illuminate\Support\Str::limit($survei->deskripsi, 120) }}</p>
                            @endif
                        </div>
                        <span class="btn btn-sm btn-outline-primary flex-shrink-0">Isi Survei</span>
                    </div>
                </a>
            @empty
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 text-center text-muted">
                        Belum ada survei yang dibuka untuk diisi saat ini.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
