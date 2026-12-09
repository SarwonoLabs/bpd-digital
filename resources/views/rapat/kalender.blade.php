@extends('layouts.app')

@section('title', 'Kalender Rapat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 fw-bold mb-1">Kalender Rapat</h1>
        <p class="text-muted small mb-0">{{ $bulanAktif->translatedFormat('F Y') }}</p>
    </div>
    <div class="d-flex gap-2 align-items-center">
        <a href="{{ route('rapat.kalender', ['bulan' => $bulanSebelumnya->month, 'tahun' => $bulanSebelumnya->year]) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-chevron-left"></i>
        </a>
        <a href="{{ route('rapat.kalender') }}" class="btn btn-sm btn-outline-secondary">Hari Ini</a>
        <a href="{{ route('rapat.kalender', ['bulan' => $bulanBerikutnya->month, 'tahun' => $bulanBerikutnya->year]) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-chevron-right"></i>
        </a>
        <a href="{{ route('rapat.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-list-ul me-1"></i>Daftar
        </a>
    </div>
</div>

<div class="stat-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-bordered mb-0 calendar-table">
            <thead class="table-light">
                <tr>
                    @foreach (['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $namaHari)
                        <th class="text-center small text-uppercase text-muted" title="{{ $namaHari }}">
                            <span class="d-none d-sm-inline">{{ $namaHari }}</span>
                            <span class="d-sm-none">{{ \Illuminate\Support\Str::limit($namaHari, 3, '') }}</span>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($minggu as $pekan)
                    <tr>
                        @foreach ($pekan as $hari)
                            @php
                                $kunci = $hari->format('Y-m-d');
                                $rapatHariIni = $rapatBulanIni->get($kunci, collect());
                                $diBulanIni = $hari->month === $bulanAktif->month;
                                $hariIni = $hari->isToday();
                            @endphp
                            <td class="calendar-cell {{ $diBulanIni ? '' : 'text-muted bg-light' }} {{ $hariIni ? 'calendar-today' : '' }}">
                                <div class="small fw-semibold mb-1">{{ $hari->day }}</div>
                                @foreach ($rapatHariIni->take(3) as $item)
                                    <a href="{{ route('rapat.show', $item) }}" class="calendar-pill status-{{ $item->status }} d-block text-truncate mb-1" title="{{ $item->judul }}">
                                        {{ $item->judul }}
                                    </a>
                                @endforeach
                                @if ($rapatHariIni->count() > 3)
                                    <div class="small text-muted">+{{ $rapatHariIni->count() - 3 }} lagi</div>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
