<?php

return [
    'name' => env('RENTAL_NAME', 'Cereaktive Rental Mobil'),
    // Nilai awal pengaturan rental; admin dapat mengubahnya di halaman
    // Pengaturan (tabel settings menimpa nilai di sini).
    'address' => env('RENTAL_ADDRESS', ''),
    'phone' => env('RENTAL_PHONE', ''),
    'whatsapp' => env('RENTAL_WHATSAPP', ''),
    'admin_whatsapp' => env('RENTAL_ADMIN_WHATSAPP', ''),
    'email' => env('RENTAL_EMAIL', ''),
    'operating_hours' => env('RENTAL_OPERATING_HOURS', ''),
    'rental_terms' => env('RENTAL_TERMS', ''),
    'whatsapp_gateway' => [
        'fonnte_token' => env('FONNTE_TOKEN'),
        'fonnte_endpoint' => env('FONNTE_ENDPOINT', 'https://api.fonnte.com/send'),
    ],
    'deposit' => (int) env('RENTAL_DEPOSIT', 500000),
    'late_fee_per_day' => (int) env('RENTAL_LATE_FEE_PER_DAY', 100000),
    'bank_name' => env('RENTAL_BANK_NAME', 'BCA'),
    'bank_account' => env('RENTAL_BANK_ACCOUNT', ''),
    'bank_holder' => env('RENTAL_BANK_HOLDER', ''),
    'gps' => [
        // Mobil dianggap online bila posisi terakhir tidak lebih tua dari ini.
        'online_minutes' => (int) env('RENTAL_GPS_ONLINE_MINUTES', 5),
        // Pusat peta awal (Cilacap).
        'center_latitude' => (float) env('RENTAL_GPS_CENTER_LATITUDE', -7.718),
        'center_longitude' => (float) env('RENTAL_GPS_CENTER_LONGITUDE', 109.015),
    ],
    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
    ],
];
