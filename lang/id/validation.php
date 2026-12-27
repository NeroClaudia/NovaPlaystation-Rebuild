<?php

return [
    'accepted' => ':Attribute harus disetujui.',

    'confirmed' => 'Konfirmasi :attribute tidak cocok.',

    'current_password' => 'Kata sandi saat ini salah.',

    'email' => 'Masukkan alamat email yang valid.',

    'exists' => ':Attribute tidak ditemukan.',

    'integer' => ':Attribute harus berupa bilangan bulat.',

    'numeric' => ':Attribute harus berupa angka.',

    'regex' => 'Format :attribute tidak valid.',

    'required' => ':Attribute wajib diisi.',

    'string' => ':Attribute harus berupa teks.',

    'unique' => ':Attribute sudah terdaftar.',

    'min' => [
        'string' => ':Attribute minimal :min karakter.',
        'numeric' => ':Attribute minimal :min.',
        'array' => ':Attribute minimal berisi :min item.',
    ],

    'max' => [
        'string' => ':Attribute maksimal :max karakter.',
        'numeric' => ':Attribute maksimal :max.',
        'array' => ':Attribute maksimal berisi :max item.',
    ],

    'password' => [
        'letters' => 'Kata sandi harus mengandung setidaknya satu huruf.',

        'mixed' => 'Kata sandi harus mengandung huruf besar dan huruf kecil.',

        'numbers' => 'Kata sandi harus mengandung setidaknya satu angka.',

        'symbols' => 'Kata sandi harus mengandung setidaknya satu simbol.',

        'uncompromised' => 'Kata sandi ini pernah ditemukan dalam kebocoran data. Gunakan kata sandi lain.',
    ],

    'custom' => [
        'phone' => [
            'regex' => 'Masukkan nomor HP yang valid.',
        ],

        'password' => [
            'confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ],
    ],

    'attributes' => [
        'name' => 'nama lengkap',
        'email' => 'email',
        'phone' => 'nomor HP',
        'password' => 'kata sandi',
        'password_confirmation' => 'konfirmasi kata sandi',
        'current_password' => 'kata sandi saat ini',
        'address' => 'alamat',
        'code' => 'kode verifikasi',
        'recovery_code' => 'kode pemulihan',
    ],
];
