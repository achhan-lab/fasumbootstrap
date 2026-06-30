<?php

return [

    'defaults' => [
        'guard' => 'pelapor',
        'passwords' => null,
    ],

    'guards' => [
        'pelapor' => [
            'driver' => 'session',
            'provider' => 'penggunas',
        ],
        'admin' => [
            'driver' => 'session',
            'provider' => 'penggunas',
        ],
    ],

    'providers' => [
        'penggunas' => [
            'driver' => 'eloquent',
            'model' => App\Models\Pengguna::class,
        ],
    ],

    'password_timeout' => 10800,

];
