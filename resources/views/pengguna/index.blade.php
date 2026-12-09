@extends('layouts.app')

@section('title', 'Akun Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 fw-bold mb-1">Akun Pengguna</h1>
        <p class="text-muted small mb-0">Kelola akun staf internal BPD & Pemerintah Desa.</p>
    </div>
    <a href="{{ route('pengguna.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Akun
    </a>
</div>

<div class="stat-card p-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peran</th>
                    <th>Bidang</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengguna as $item)
                    <tr>
                        <td class="small fw-semibold">{{ $item->name }}</td>
                        <td class="small">{{ $item->email }}</td>
                        <td class="small">{{ $item->labelRole() }}</td>
                        <td class="small">{{ $item->bidang->nama_bidang ?? '—' }}</td>
                        <td>
                            @if ($item->is_aktif)
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary-emphasis">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('pengguna.edit', $item) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if ($item->id !== auth()->id())
                                <form method="POST" action="{{ route('pengguna.destroy', $item) }}" class="d-inline" data-konfirmasi="Nonaktifkan akun ini?">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-slash-circle"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada akun.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $pengguna->links() }}</div>
@endsection
