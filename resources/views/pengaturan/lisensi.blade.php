@extends('layouts.app')

@section('title', 'Lisensi BPD Digital')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold mb-1">Lisensi BPD Digital</h1>
    <p class="text-muted small mb-0">
        BPD Digital tetap berfungsi penuh tanpa lisensi. Yang berubah hanya iklan Desanta pada
        halaman staf — selama belum berlisensi, satu pita iklan kecil tampil di bagian bawah
        halaman. Mengaktivasi lisensi menghentikannya.
    </p>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3">
                @if ($keadaan['sah'])
                    <i class="bi bi-patch-check-fill text-success me-1"></i>Berlisensi
                @else
                    <i class="bi bi-megaphone text-warning me-1"></i>Belum Berlisensi — Iklan Tampil
                @endif
            </h2>

            @if (session('sukses'))
                <div class="alert alert-success small">{{ session('sukses') }}</div>
            @endif
            @if (session('gagal'))
                <div class="alert alert-danger small">{{ session('gagal') }}</div>
            @endif

            @if (! $keadaan['sah'])
                <p class="text-muted small mb-3">{{ $keadaan['alasan'] }}</p>
            @endif

            @if ($keadaan['isi'])
                <table class="table table-sm small mb-3">
                    <tr><td class="text-muted">Domain terdaftar</td><td>{{ $keadaan['isi']['domain'] ?? '—' }}</td></tr>
                    <tr>
                        <td class="text-muted">Masa berlaku</td>
                        <td>
                            @if ($keadaan['isi']['seumur_hidup'] ?? false)
                                <span class="badge bg-primary"><i class="bi bi-infinity"></i> Seumur hidup</span>
                            @elseif (! empty($keadaan['isi']['berlaku_sampai']))
                                {{ \Illuminate\Support\Carbon::parse($keadaan['isi']['berlaku_sampai'])->translatedFormat('d F Y') }}
                            @else
                                otomatis setahun
                            @endif
                        </td>
                    </tr>
                </table>
            @endif

            <div class="mb-2 position-relative">
                <label class="form-label small mb-1" for="cari_desa_nama">Tidak Tahu Kode Desa?</label>
                <input type="text" id="cari_desa_nama" class="form-control form-control-sm" autocomplete="off"
                       placeholder="Ketik nama desa Anda, contoh: Bojanegara">
                <div id="cari_desa_hasil" class="list-group position-absolute w-100 shadow-sm"
                     style="z-index: 1000; display: none; max-height: 220px; overflow-y: auto;"></div>
                <div class="form-text">Cari nama desa Anda, lalu pilih dari daftar — Kode Desa akan terisi otomatis.</div>
            </div>

            <form method="POST" action="{{ route('pengaturan.lisensi.aktivasi') }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-sm-8">
                    <label class="form-label small mb-1" for="kode_desa">Kode Desa</label>
                    <input type="text" id="kode_desa" name="kode_desa" class="form-control form-control-sm @error('kode_desa') is-invalid @enderror"
                           value="{{ old('kode_desa') }}" placeholder="33.xx.xx.xxxx" maxlength="13">
                    @error('kode_desa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-4">
                    <button class="btn btn-sm btn-primary w-100"><i class="bi bi-key me-1"></i>Aktivasi</button>
                </div>
            </form>

            <script nonce="{{ csp_nonce() }}">
                (function () {
                    var input = document.getElementById('cari_desa_nama');
                    var hasil = document.getElementById('cari_desa_hasil');
                    var kodeDesaInput = document.getElementById('kode_desa');
                    if (!input || !hasil || !kodeDesaInput) return;

                    var timer = null;

                    function sembunyikan() {
                        hasil.style.display = 'none';
                        hasil.innerHTML = '';
                    }

                    input.addEventListener('input', function () {
                        var q = input.value.trim();
                        clearTimeout(timer);

                        if (q.length < 3) {
                            sembunyikan();
                            return;
                        }

                        timer = setTimeout(function () {
                            fetch('{{ route('pengaturan.lisensi.cari-desa') }}?q=' + encodeURIComponent(q), {
                                headers: {'Accept': 'application/json'},
                            })
                                .then(function (r) { return r.json(); })
                                .then(function (d) {
                                    var data = (d && d.data) || [];
                                    hasil.innerHTML = '';

                                    if (data.length === 0) {
                                        sembunyikan();
                                        return;
                                    }

                                    data.forEach(function (item) {
                                        var tombol = document.createElement('button');
                                        tombol.type = 'button';
                                        tombol.className = 'list-group-item list-group-item-action small';
                                        tombol.textContent = item.label;
                                        tombol.addEventListener('click', function () {
                                            kodeDesaInput.value = item.kode_desa;
                                            input.value = item.label;
                                            sembunyikan();
                                        });
                                        hasil.appendChild(tombol);
                                    });

                                    hasil.style.display = 'block';
                                })
                                .catch(function () { sembunyikan(); });
                        }, 350);
                    });

                    document.addEventListener('click', function (e) {
                        if (e.target !== input) sembunyikan();
                    });
                })();
            </script>

            @if ($keadaan['isi'])
                <form method="POST" action="{{ route('pengaturan.lisensi.lepas') }}" class="mt-2"
                      data-konfirmasi="Lepas lisensi dari pemasangan ini? Iklan Desanta akan tampil kembali.">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle me-1"></i>Lepas Lisensi</button>
                </form>
            @endif

            <p class="small text-muted mt-3 mb-0">
                Domain pemasangan ini: <code>{{ $domainSekarang }}</code>.
                Server lisensi: <code>{{ $serverLisensi }}</code>.
                @if (! $kunciPublik['sah'])
                    <br><span class="text-danger">{{ $kunciPublik['alasan'] }}</span>
                @endif
                @if ($terakhirDiperiksa)
                    <br>Terakhir diperiksa: {{ $terakhirDiperiksa->translatedFormat('d M Y H:i') }}.
                @endif
            </p>
        </div>

        @unless ($keadaan['sah'])
            <div class="row g-3 mt-1">
                <div class="col-sm-6">
                    @php
                        $lynkSekaliBeli = $info['lynk']['sekali_beli'] ?? null;
                        $gambarSekaliBeli = $info['gambar_sekali_beli'] ?? asset('assets/images/iklan-bawaan-sekali-beli.jpg');
                    @endphp
                    @if (filled($lynkSekaliBeli))
                        <a href="{{ $lynkSekaliBeli }}" target="_blank" rel="noopener" class="d-block">
                            <img src="{{ $gambarSekaliBeli }}"
                                 alt="Lisensi BPD Digital — Sekali Beli" class="img-fluid rounded shadow-sm w-100">
                        </a>
                    @else
                        <img src="{{ $gambarSekaliBeli }}"
                             alt="Lisensi BPD Digital — Sekali Beli" class="img-fluid rounded shadow-sm w-100">
                    @endif
                </div>
                <div class="col-sm-6">
                    @php
                        $lynkTahunan = $info['lynk']['tahunan'] ?? null;
                        $gambarTahunan = $info['gambar_tahunan'] ?? asset('assets/images/iklan-bawaan-langganan.jpg');
                    @endphp
                    @if (filled($lynkTahunan))
                        <a href="{{ $lynkTahunan }}" target="_blank" rel="noopener" class="d-block">
                            <img src="{{ $gambarTahunan }}"
                                 alt="Lisensi BPD Digital — Langganan 1 Tahun" class="img-fluid rounded shadow-sm w-100">
                        </a>
                    @else
                        <img src="{{ $gambarTahunan }}"
                             alt="Lisensi BPD Digital — Langganan 1 Tahun" class="img-fluid rounded shadow-sm w-100">
                    @endif
                </div>
            </div>
        @endunless
    </div>

    <div class="col-lg-5">
        <div class="stat-card">
            <h2 class="h6 fw-bold mb-3"><i class="bi bi-tag me-1"></i>Harga Lisensi</h2>

            @if ($info && (filled($info['harga_sekali_beli'] ?? null) || filled($info['harga_tahunan'] ?? null)))
                <ul class="list-unstyled mb-2">
                    @if (filled($info['harga_sekali_beli'] ?? null))
                        <li class="mb-2">
                            <span class="d-block h5 fw-bold mb-0">Rp{{ number_format($info['harga_sekali_beli'], 0, ',', '.') }}</span>
                            <span class="text-muted small">Sekali beli &mdash; berlaku seumur hidup, tidak kedaluwarsa.</span>
                        </li>
                    @endif
                    @if (filled($info['harga_tahunan'] ?? null))
                        <li>
                            <span class="d-block h5 fw-bold mb-0">Rp{{ number_format($info['harga_tahunan'], 0, ',', '.') }}<small class="text-muted fw-normal">/tahun</small></span>
                            <span class="text-muted small">Berlangganan &mdash; berlaku 1 tahun, iklan tampil lagi bila tidak diperpanjang.</span>
                        </li>
                    @endif
                </ul>
                <p class="text-muted small mb-2">Harga ditentukan Desanta dan dapat berubah sewaktu-waktu.</p>
                <form method="POST" action="{{ route('pengaturan.lisensi.sinkron') }}" class="mb-3">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>Sinkron Sekarang
                    </button>
                    <span class="text-muted small d-block mt-1">
                        Baru mengubah harga/rekening/kontak di Desanta? Data di halaman ini bisa
                        tertinggal sampai 1 jam sebelum tersinkron otomatis — tekan tombol ini untuk
                        langsung memperbarui.
                    </span>
                </form>
            @else
                <p class="text-muted small mb-3">
                    Harga belum tercantum di sini — hubungi Desanta untuk informasi terbaru.
                </p>
            @endif

            @if (filled($info['lynk']['sekali_beli'] ?? null) || filled($info['lynk']['tahunan'] ?? null))
                <p class="small mb-1 fw-semibold">Beli langsung &mdash; aktif otomatis setelah pembayaran:</p>
                <ul class="list-unstyled small mb-3">
                    @if (filled($info['lynk']['sekali_beli'] ?? null))
                        <li class="mb-1"><i class="bi bi-lightning-charge-fill me-1 text-warning"></i>
                            <a href="{{ $info['lynk']['sekali_beli'] }}" target="_blank" rel="noopener">Beli Sekali Bayar via Lynk.id</a>
                        </li>
                    @endif
                    @if (filled($info['lynk']['tahunan'] ?? null))
                        <li><i class="bi bi-lightning-charge-fill me-1 text-warning"></i>
                            <a href="{{ $info['lynk']['tahunan'] }}" target="_blank" rel="noopener">Beli Langganan 1 Tahun via Lynk.id</a>
                        </li>
                    @endif
                </ul>
            @endif

            @if (filled($rekening))
                <p class="small mb-2 fw-semibold">Transfer manual ke rekening berikut:</p>
                <ul class="list-unstyled small mb-3">
                    @foreach ($rekening as $r)
                        <li class="d-flex align-items-center gap-2 mb-2 pb-2 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            @if (filled($r['logo'] ?? null))
                                <img src="{{ $r['logo'] }}" alt="{{ $r['bank'] }}" height="24" style="object-fit:contain;">
                            @else
                                <span class="badge bg-secondary">{{ $r['bank'] }}</span>
                            @endif
                            <span>
                                <span class="d-block fw-semibold">{{ $r['nomor_rekening'] }}</span>
                                <span class="d-block text-muted">a.n. {{ $r['atas_nama'] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if (filled($kontak['whatsapp'] ?? null) || filled($kontak['telegram'] ?? null) || filled($kontak['situs'] ?? null))
                <p class="small mb-1 fw-semibold">Atau hubungi Desanta untuk konfirmasi / pertanyaan:</p>
                <ul class="list-unstyled small mb-0">
                    @if (filled($kontak['whatsapp'] ?? null))
                        <li><i class="bi bi-whatsapp me-1 text-success"></i>
                            <a href="https://wa.me/{{ $waInternasional }}" target="_blank" rel="noopener">Hubungi via WhatsApp</a>
                        </li>
                    @endif
                    @if (filled($kontak['telegram'] ?? null))
                        <li><i class="bi bi-telegram me-1 text-info"></i>
                            <a href="https://t.me/{{ $kontak['telegram'] }}" target="_blank" rel="noopener">{{ '@'.$kontak['telegram'] }}</a>
                        </li>
                    @endif
                    @if (filled($kontak['situs'] ?? null))
                        <li><i class="bi bi-globe me-1"></i>
                            <a href="{{ $kontak['situs'] }}" target="_blank" rel="noopener">{{ $kontak['situs'] }}</a>
                        </li>
                    @endif
                </ul>
            @elseif (blank($rekening))
                <p class="text-muted small mb-0">
                    Kontak Desanta belum tersedia di sini — kemungkinan belum ada sinkronisasi
                    pertama ke server Desanta. Coba lagi dalam beberapa menit, atau kunjungi
                    <a href="https://desanta.id" target="_blank" rel="noopener">desanta.id</a>.
                </p>
            @endif
        </div>
    </div>
</div>
@endsection
