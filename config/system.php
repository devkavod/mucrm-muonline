<?php

return [
    'theme'   => 'default',
    'domain'  => '',
    'url'     => '',
    'license' => [
        'master_key' => 'mucrm-key-e97d669b31550ced81690c3f41d021219edec538a543cadbd4cf1923238c2301',
    ],
    'environment' => 'local',
    'debug'       => true,
    'timestamp'   => 'America/Sao_Paulo',
    'database'    => [
        'default' => 'sqlsrv',
        'sqlsrv'  => [
            'connection' => [
                'driver'   => 'sqlsrv',
                'host'     => '127.0.0.1',
                'port'     => '1433',
                'database' => 'OGOCXS6',
                'username' => 'sa',
                'password' => '3',
            ],
        ],
        'mysql' => [
            'connection' => [
                'driver'   => 'mysql',
                'host'     => 'localhost',
                'port'     => '3306',
                'database' => 'mucrm',
                'username' => 'root',
                'password' => '',
            ],
        ],
        'pgsql' => [
            'connection' => [
                'driver'   => 'pgsql',
                'host'     => 'localhost',
                'port'     => '5432',
                'database' => 'mucrm',
                'username' => 'postgres',
                'password' => '123456',
            ],
        ],
    ],
    'mail' => [
        'mailer'   => 'smtp',
        'scheme'   => 'null',
        'host'     => 'sandbox.smtp.mailtrap.io',
        'port'     => 2525,
        'username' => '679dae954e64d5',
        'password' => '9083ec8629768b',
        'from'     => [
            'address' => 'hello@example.com',
            'name'    => 'MUCRM Game Framework',
        ],
    ],
    'images' => [
        'slider' => [
            'width'  => 733,
            'height' => 286,
        ],
        'modal' => [
            'width'  => 800,
            'height' => 800,
        ],
        'quality' => 80,
    ],
];
