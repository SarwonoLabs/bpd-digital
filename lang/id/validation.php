<?php

/*
|--------------------------------------------------------------------------
| Pesan Validasi Bahasa Indonesia
|--------------------------------------------------------------------------
|
| APP_LOCALE bernilai "id", tetapi Laravel tidak menyertakan terjemahan
| bawaan untuk bahasa ini — tanpa berkas ini aplikasi jatuh ke bahasa
| Inggris dan warga yang mengisi formulir publik akan membaca "The judul
| field is required." Seluruh kaidah bawaan diterjemahkan di sini, bukan
| hanya yang kebetulan dipakai hari ini, supaya kaidah yang ditambahkan
| kelak tidak diam-diam kembali berbahasa Inggris.
|
*/

return [

    'accepted' => 'Kolom :attribute harus disetujui.',
    'accepted_if' => 'Kolom :attribute harus disetujui bila :other bernilai :value.',
    'active_url' => 'Kolom :attribute bukan URL yang sah.',
    'after' => 'Kolom :attribute harus berisi tanggal setelah :date.',
    'after_or_equal' => 'Kolom :attribute harus berisi tanggal setelah atau sama dengan :date.',
    'alpha' => 'Kolom :attribute hanya boleh berisi huruf.',
    'alpha_dash' => 'Kolom :attribute hanya boleh berisi huruf, angka, strip, dan garis bawah.',
    'alpha_num' => 'Kolom :attribute hanya boleh berisi huruf dan angka.',
    'array' => 'Kolom :attribute harus berupa daftar.',
    'ascii' => 'Kolom :attribute hanya boleh berisi karakter dan simbol satu bita.',
    'before' => 'Kolom :attribute harus berisi tanggal sebelum :date.',
    'before_or_equal' => 'Kolom :attribute harus berisi tanggal sebelum atau sama dengan :date.',

    'between' => [
        'array' => 'Kolom :attribute harus berisi antara :min sampai :max butir.',
        'file' => 'Berkas :attribute harus berukuran antara :min sampai :max kilobita.',
        'numeric' => 'Kolom :attribute harus bernilai antara :min sampai :max.',
        'string' => 'Kolom :attribute harus berisi antara :min sampai :max karakter.',
    ],

    'boolean' => 'Kolom :attribute hanya boleh bernilai ya atau tidak.',
    'can' => 'Kolom :attribute berisi nilai yang tidak diizinkan.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'contains' => 'Kolom :attribute tidak memuat nilai yang diwajibkan.',
    'current_password' => 'Kata sandi yang dimasukkan tidak benar.',
    'date' => 'Kolom :attribute bukan tanggal yang sah.',
    'date_equals' => 'Kolom :attribute harus berisi tanggal yang sama dengan :date.',
    'date_format' => 'Kolom :attribute tidak sesuai format :format.',
    'decimal' => 'Kolom :attribute harus memiliki :decimal angka di belakang koma.',
    'declined' => 'Kolom :attribute harus ditolak.',
    'declined_if' => 'Kolom :attribute harus ditolak bila :other bernilai :value.',
    'different' => 'Kolom :attribute dan :other harus berbeda.',
    'digits' => 'Kolom :attribute harus terdiri dari :digits angka.',
    'digits_between' => 'Kolom :attribute harus terdiri dari :min sampai :max angka.',
    'dimensions' => 'Ukuran gambar pada :attribute tidak sesuai ketentuan.',
    'distinct' => 'Kolom :attribute berisi nilai yang kembar.',
    'doesnt_end_with' => 'Kolom :attribute tidak boleh diakhiri salah satu dari: :values.',
    'doesnt_start_with' => 'Kolom :attribute tidak boleh diawali salah satu dari: :values.',
    'email' => 'Kolom :attribute harus berupa alamat surel yang sah.',
    'ends_with' => 'Kolom :attribute harus diakhiri salah satu dari: :values.',
    'enum' => 'Pilihan pada :attribute tidak sah.',
    'exists' => 'Pilihan pada :attribute tidak ditemukan.',
    'extensions' => 'Berkas :attribute harus berekstensi salah satu dari: :values.',
    'file' => 'Kolom :attribute harus berupa berkas.',
    'filled' => 'Kolom :attribute wajib diisi.',

    'gt' => [
        'array' => 'Kolom :attribute harus berisi lebih dari :value butir.',
        'file' => 'Berkas :attribute harus lebih besar dari :value kilobita.',
        'numeric' => 'Kolom :attribute harus lebih besar dari :value.',
        'string' => 'Kolom :attribute harus lebih dari :value karakter.',
    ],

    'gte' => [
        'array' => 'Kolom :attribute harus berisi :value butir atau lebih.',
        'file' => 'Berkas :attribute harus berukuran :value kilobita atau lebih.',
        'numeric' => 'Kolom :attribute harus bernilai :value atau lebih.',
        'string' => 'Kolom :attribute harus berisi :value karakter atau lebih.',
    ],

    'hex_color' => 'Kolom :attribute harus berupa kode warna heksadesimal yang sah.',
    'image' => 'Kolom :attribute harus berupa gambar.',
    'in' => 'Pilihan pada :attribute tidak sah.',
    'in_array' => 'Kolom :attribute tidak ada di dalam :other.',
    'integer' => 'Kolom :attribute harus berupa bilangan bulat.',
    'ip' => 'Kolom :attribute harus berupa alamat IP yang sah.',
    'ipv4' => 'Kolom :attribute harus berupa alamat IPv4 yang sah.',
    'ipv6' => 'Kolom :attribute harus berupa alamat IPv6 yang sah.',
    'json' => 'Kolom :attribute harus berupa teks JSON yang sah.',
    'list' => 'Kolom :attribute harus berupa daftar.',

    'lt' => [
        'array' => 'Kolom :attribute harus berisi kurang dari :value butir.',
        'file' => 'Berkas :attribute harus lebih kecil dari :value kilobita.',
        'numeric' => 'Kolom :attribute harus lebih kecil dari :value.',
        'string' => 'Kolom :attribute harus kurang dari :value karakter.',
    ],

    'lte' => [
        'array' => 'Kolom :attribute tidak boleh lebih dari :value butir.',
        'file' => 'Berkas :attribute tidak boleh lebih dari :value kilobita.',
        'numeric' => 'Kolom :attribute tidak boleh lebih dari :value.',
        'string' => 'Kolom :attribute tidak boleh lebih dari :value karakter.',
    ],

    'mac_address' => 'Kolom :attribute harus berupa alamat MAC yang sah.',

    'max' => [
        'array' => 'Kolom :attribute tidak boleh berisi lebih dari :max butir.',
        'file' => 'Berkas :attribute tidak boleh lebih dari :max kilobita.',
        'numeric' => 'Kolom :attribute tidak boleh lebih dari :max.',
        'string' => 'Kolom :attribute tidak boleh lebih dari :max karakter.',
    ],

    'max_digits' => 'Kolom :attribute tidak boleh lebih dari :max angka.',
    'mimes' => 'Berkas :attribute harus berjenis: :values.',
    'mimetypes' => 'Berkas :attribute harus berjenis: :values.',

    'min' => [
        'array' => 'Kolom :attribute harus berisi sekurangnya :min butir.',
        'file' => 'Berkas :attribute harus berukuran sekurangnya :min kilobita.',
        'numeric' => 'Kolom :attribute tidak boleh kurang dari :min.',
        'string' => 'Kolom :attribute harus berisi sekurangnya :min karakter.',
    ],

    'min_digits' => 'Kolom :attribute harus terdiri dari sekurangnya :min angka.',
    'missing' => 'Kolom :attribute tidak boleh ada.',
    'missing_if' => 'Kolom :attribute tidak boleh ada bila :other bernilai :value.',
    'missing_unless' => 'Kolom :attribute tidak boleh ada kecuali :other bernilai :value.',
    'missing_with' => 'Kolom :attribute tidak boleh ada bila :values ada.',
    'missing_with_all' => 'Kolom :attribute tidak boleh ada bila seluruh :values ada.',
    'multiple_of' => 'Kolom :attribute harus kelipatan dari :value.',
    'not_in' => 'Pilihan pada :attribute tidak sah.',
    'not_regex' => 'Format :attribute tidak sah.',
    'numeric' => 'Kolom :attribute harus berupa angka.',
    'present' => 'Kolom :attribute harus ada.',
    'present_if' => 'Kolom :attribute harus ada bila :other bernilai :value.',
    'present_unless' => 'Kolom :attribute harus ada kecuali :other bernilai :value.',
    'present_with' => 'Kolom :attribute harus ada bila :values ada.',
    'present_with_all' => 'Kolom :attribute harus ada bila seluruh :values ada.',
    'prohibited' => 'Kolom :attribute tidak boleh diisi.',
    'prohibited_if' => 'Kolom :attribute tidak boleh diisi bila :other bernilai :value.',
    'prohibited_if_accepted' => 'Kolom :attribute tidak boleh diisi bila :other disetujui.',
    'prohibited_if_declined' => 'Kolom :attribute tidak boleh diisi bila :other ditolak.',
    'prohibited_unless' => 'Kolom :attribute tidak boleh diisi kecuali :other ada di dalam :values.',
    'prohibits' => 'Kolom :attribute membuat :other tidak boleh diisi.',
    'regex' => 'Format :attribute tidak sah.',
    'required' => 'Kolom :attribute wajib diisi.',
    'required_array_keys' => 'Kolom :attribute harus memuat entri untuk: :values.',
    'required_if' => 'Kolom :attribute wajib diisi bila :other bernilai :value.',
    'required_if_accepted' => 'Kolom :attribute wajib diisi bila :other disetujui.',
    'required_if_declined' => 'Kolom :attribute wajib diisi bila :other ditolak.',
    'required_unless' => 'Kolom :attribute wajib diisi kecuali :other ada di dalam :values.',
    'required_with' => 'Kolom :attribute wajib diisi bila :values ada.',
    'required_with_all' => 'Kolom :attribute wajib diisi bila seluruh :values ada.',
    'required_without' => 'Kolom :attribute wajib diisi bila :values tidak ada.',
    'required_without_all' => 'Kolom :attribute wajib diisi bila tidak satu pun :values ada.',
    'same' => 'Kolom :attribute dan :other harus sama.',

    'size' => [
        'array' => 'Kolom :attribute harus berisi :size butir.',
        'file' => 'Berkas :attribute harus berukuran :size kilobita.',
        'numeric' => 'Kolom :attribute harus bernilai :size.',
        'string' => 'Kolom :attribute harus berisi :size karakter.',
    ],

    'starts_with' => 'Kolom :attribute harus diawali salah satu dari: :values.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'timezone' => 'Kolom :attribute harus berupa zona waktu yang sah.',
    'unique' => ':attribute sudah dipakai.',
    'uploaded' => 'Berkas :attribute gagal diunggah.',
    'uppercase' => 'Kolom :attribute harus berupa huruf besar.',
    'url' => 'Kolom :attribute harus berupa URL yang sah.',
    'ulid' => 'Kolom :attribute harus berupa ULID yang sah.',
    'uuid' => 'Kolom :attribute harus berupa UUID yang sah.',

    'custom' => [
        'password' => [
            'min' => 'Kata sandi harus terdiri dari sekurangnya :min karakter.',
        ],
        'sandi_baru' => [
            'min' => 'Kata sandi baru harus terdiri dari sekurangnya :min karakter.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Penamaan medan
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'name' => 'nama',
        'email' => 'email',
        'password' => 'kata sandi',
        'password_confirmation' => 'konfirmasi kata sandi',
        'sandi_saat_ini' => 'kata sandi saat ini',
        'sandi_baru' => 'kata sandi baru',
        'sandi_baru_confirmation' => 'konfirmasi kata sandi baru',
        'no_hp' => 'nomor HP',
        'role' => 'peran',
        'jabatan' => 'jabatan',
        'bidang_id' => 'bidang',
        'nama_bidang' => 'nama bidang',
        'deskripsi' => 'deskripsi',
        'periode_mulai' => 'periode mulai',
        'periode_selesai' => 'periode selesai',
        'foto' => 'foto',
        'kategori_id' => 'kategori',
        'judul' => 'judul',
        'lokasi' => 'lokasi',
        'nama_pelapor' => 'nama pelapor',
        'kontak_pelapor' => 'nomor HP',
        'is_anonim' => 'kerahasiaan identitas',
        'status' => 'status',
        'catatan' => 'catatan',
        'lampiran' => 'lampiran',
        'berkas' => 'berkas',
        'ditugaskan_ke' => 'penanggung jawab',
        'nomor_tiket' => 'nomor tiket',
        'token' => 'kode akses',
    ],

];
