<?php

return [
    'name' => env('RENTAL_NAME', 'Cereaktive Rental Mobil'),
    'deposit' => (int) env('RENTAL_DEPOSIT', 500000),
    'late_fee_per_day' => (int) env('RENTAL_LATE_FEE_PER_DAY', 100000),
    'bank_name' => env('RENTAL_BANK_NAME', 'BCA'),
    'bank_account' => env('RENTAL_BANK_ACCOUNT', ''),
    'bank_holder' => env('RENTAL_BANK_HOLDER', ''),
    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN),
    ],
];
