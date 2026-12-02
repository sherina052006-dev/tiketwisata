<?php

return [
    'password' => [
        'letters' => ':Attribute harus mengandung setidaknya satu huruf.',
        'mixed' => ':Attribute harus mengandung setidaknya satu huruf besar (kapital) dan satu huruf kecil.',
        'numbers' => ':Attribute harus mengandung setidaknya satu angka.',
        'symbols' => ':Attribute harus mengandung setidaknya satu simbol atau kode unik (contoh: @, #, $, !).',
        'uncompromised' => ':Attribute yang diberikan pernah bocor dalam data breach publik. Silakan gunakan :attribute lain.',
    ],
    'min' => [
        'string' => ':Attribute minimal harus berukuran :min karakter.',
    ],
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'required' => ':Attribute wajib diisi.',
    'attributes' => [
        'password' => 'Kata sandi',
        'password_confirmation' => 'Konfirmasi kata sandi',
        'current_password' => 'Kata sandi saat ini',
    ],
];
