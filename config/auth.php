<?php

return [
    'defaults' => [
        'guard'     => 'web',
        'passwords' => 'doctors',
    ],

    'guards' => [
        'web' => [
            'driver'   => 'session',
            'provider' => 'doctors',
        ],
    ],

    'providers' => [
        'doctors' => [
            'driver' => 'eloquent',
            'model'  => App\Models\Doctor::class,
        ],
    ],

    'passwords' => [
        'doctors' => [
            'provider' => 'doctors',
            'table'    => 'password_reset_tokens',
            'expire'   => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];
