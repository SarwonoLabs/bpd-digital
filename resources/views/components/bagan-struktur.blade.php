@props(['baris', 'periode' => null])

<div class="bagan-struktur">
    <div class="bagan-judul">
        <div>Struktur Organisasi Badan Permusyawaratan Desa (BPD)</div>
        <div>Desa {{ setting('identitas.nama_desa') }} Kecamatan {{ setting('identitas.kecamatan') }} Kabupaten {{ setting('identitas.kabupaten') }}</div>
        @if ($periode)
            <div>Periode {{ $periode->nama }}</div>
        @endif
    </div>

    @if ($baris->isEmpty())
        <p class="text-center text-muted small my-4">Struktur organisasi belum diisi.</p>
    @endif

    <div class="bagan-badan">
        @foreach ($baris as $nomor => $kotak)
            @php
                // Dua pengurus inti dalam satu baris (mis. Sekretaris & Bendahara)
                // diletakkan di kiri-kanan batang tengah, bukan bercabang.
                $samping = $kotak->count() === 2 && $kotak->every(fn ($k) => $k->jenis === 'inti') && ! $loop->first && ! $loop->last;
                $cabang = $kotak->count() > 1 && ! $samping;
            @endphp
            <div class="bagan-baris {{ $samping ? 'bagan-samping' : '' }} {{ $cabang ? 'bagan-cabang' : '' }} {{ $loop->first ? 'bagan-pertama' : '' }}">
                @foreach ($kotak as $k)
                    <div class="bagan-sel">
                        <div class="bagan-kotak bagan-{{ $k->jenis }}">
                            <div class="bagan-jabatan">{{ $k->jabatan }}</div>
                            <div class="bagan-isi">
                                @if ($k->fotoUrl())
                                    <img src="{{ $k->fotoUrl() }}" alt="Foto {{ $k->nama }}" class="bagan-foto">
                                @endif
                                <div class="bagan-nama">{{ $k->nama }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
