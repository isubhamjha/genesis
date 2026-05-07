<?php

return [
    'default' => 'mongodb',

    'connections' => [
        'mongodb' => [
            'driver'   => 'mongodb',
            'dsn'      => env('MONGO_URI'),
            'database' => env('MONGO_DB'),
        ],
    ],

    'migrations' => 'migrations',
];
