<?php

return [
    'required' => ':attribute wajib diisi.',
    'string' => ':attribute harus berupa teks.',
    'integer' => ':attribute harus berupa angka bulat.',
    'numeric' => ':attribute harus berupa angka.',
    'unique' => ':attribute sudah terdaftar, gunakan nama lain.',
    'in' => ':attribute yang dipilih tidak valid.',
    'date_format' => ':attribute harus berformat jam (HH:MM).',
    'different' => ':attribute tidak boleh sama dengan :other.',
    'image' => ':attribute harus berupa file gambar.',
    'mimes' => ':attribute harus berformat :values.',
    'uploaded' => ':attribute gagal diunggah.',
    'min' => [
        'string' => ':attribute minimal :min karakter.',
        'numeric' => ':attribute minimal :min.',
        'file' => ':attribute minimal :min KB.',
    ],
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'numeric' => ':attribute maksimal :max.',
        'file' => ':attribute maksimal berukuran :max KB.',
    ],
    'attributes' => [
        'username' => 'Username',
        'password' => 'Password',
    ],
];
