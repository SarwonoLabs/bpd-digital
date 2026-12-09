@extends('layouts.app')

@section('title', 'Daftar Rapat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Musyawarah & Rapat</h1>
        <p class="text-muted small mb-0">
            @if (auth()->user()->isPengurusInti())
                Seluruh rapat internal BPD dan Musyawarah Desa.
            @else
                Rapat yang Anda diundang.
            @endif
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('rapat.kalender') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-calendar3 me-1"></i>Kalender
        </a>
        @if (auth()->user()->isPengurusInti())
            <a href="{{ route('rapat.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Buat Rapat
            </a>
        @endif
    </div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-sm-4 col-lg-3">
        <select name="jenis" class="form-select form-select-sm" data-kirim-otomatis>
            <option value="">Semua Jenis</option>
            @foreach ($jenisList as $value => $label)
                <option value="{{ $value }}" @selected($filterJenis === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-4 col-lg-3">
        <select name="status" class="form-select form-select-sm" data-kirim-otomatis>
            <option value="">Semua Status</option>
            @foreach ($statusList as $value => $label)
                <option value="{{ $value }}" @selected($filterStatus === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</form>

<div class="stat-card p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Judul</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rapat as $item)
                    <tr class="cursor-pointer" data-tautan="{{ route('rapat.show', $item) }}" style="cursor:pointer">
                        <td class="small">
                            {{ $item->tanggal->translatedFormat('d M Y') }}
                            <div class="text-muted">{{ \Illuminate\Support\Carbon::parse($item->waktu_mulai)->format('H:i') }} WIB</div>
                        </td>
                        <td class="small fw-semibold">{{ $item->judul }}</td>
                        <td class="small">{{ $item->labelJenis() }}</td>
                        <td class="small">{{ $item->lokasi }}</td>
                        <td><span class="status-badge status-{{ $item->status }}">{{ $item->labelStatus() }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada rapat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $rapat->links() }}</div>
@endsection
