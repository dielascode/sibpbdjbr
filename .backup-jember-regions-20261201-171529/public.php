<?php

return [
    // Pertahankan mode simulasi sampai kode adm4 Jember yang valid sudah dipetakan.
    // Pengunjung dapat berpindah ke "API Laravel" melalui kontrol di halaman Data.
    'data_mode' => env('PUBLIC_DATA_MODE', 'simulation'),

    // Isi dengan kode adm4 resmi BMKG untuk desa/kelurahan di Kabupaten Jember.
    // Jangan memakai ID database villages sebagai adm4.
    // Format: ['name' => 'Nama Kecamatan', 'desa' => [['name' => 'Nama Desa', 'adm4' => '35.09.xx.xxxx']]]
    // Kode harus diverifikasi terhadap API prakiraan BMKG sebelum dipakai.
    'regions' => [
        // Contoh struktur (BUKAN kode siap pakai):
        // [
        //     'name' => 'Nama Kecamatan',
        //     'desa' => [
        //         ['name' => 'Nama Desa/Kelurahan', 'adm4' => '35.09.XX.XXXX'],
        //     ],
        // ],
    ],
];
