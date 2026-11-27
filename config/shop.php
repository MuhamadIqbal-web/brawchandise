<?php

return [
    'bank' => [
        'name' => env('SHOP_BANK_NAME', 'Bank Mandiri'),
        'number' => env('SHOP_BANK_NUMBER', '1234567890'),
        'holder' => env('SHOP_BANK_HOLDER', 'Brawchandise'),
    ],
    'contact' => [
    'whatsapp' => env('SHOP_WHATSAPP', '6281234567890'), // format 62..., tanpa + atau 0
    'email' => env('SHOP_EMAIL', 'halo@brawchandise.test'),
    'instagram' => env('SHOP_INSTAGRAM', 'mhmdiqballllll'),
    'address' => env('SHOP_ADDRESS', 'Universitas Brawijaya, Malang'),
],

'policy' => [
    'processing_days' => env('SHOP_PROCESSING_DAYS', '1-2'),  // hari kerja dari pembayaran terverifikasi sampai dikirim
    'return_days' => (int) env('SHOP_RETURN_DAYS', 3),        // hari setelah barang diterima untuk melapor
],

    // Tambahkan 3 digit kode unik ke total transfer
    'unique_code' => true,
    // Jam sebelum pesanan "Menunggu Pembayaran" dibatalkan otomatis (0 = dimatikan)
    'order_expiry_hours' => (int) env('SHOP_ORDER_EXPIRY_HOURS', 24),
    // true = pembeli wajib login sebelum checkout
'require_login' => (bool) env('SHOP_REQUIRE_LOGIN', true),
];