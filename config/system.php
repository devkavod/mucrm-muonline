<?php

return [
  'theme' => 'default',
  'themes' => 
  [
    'gates' => 'off',
    'mails' => 'off',
    'panels' => 'off',
  ],
  'domain' => '',
  'url' => '',
  'app_key' => 'mucrm-key-e97d669b31550ced81690c3f41d021219edec538a412cadbd3cf1923238c2307',
  'environment' => 'local',
  'debug' => true,
  'timestamp' => 'America/Sao_Paulo',
  'database' => 
  [
    'default' => 'sqlsrv',
    'lock_timeout_ms' => 8000,
    'query_timeout_seconds' => 30,
    'sqlsrv' => 
    [
      'connection' => 
      [
        'driver' => 'sqlsrv',
        'host' => '127.0.0.1',
        'port' => '1433',
        'database' => 'mucrm',
        'username' => 'sa',
        'password' => '123456',
      ],
    ],
    'mysql' => 
    [
      'connection' => 
      [
        'driver' => 'mysql',
        'host' => 'localhost',
        'port' => '3306',
        'database' => 'mucrm',
        'username' => 'root',
        'password' => '123456',
      ],
    ],
    'pgsql' => 
    [
      'connection' => 
      [
        'driver' => 'pgsql',
        'host' => 'localhost',
        'port' => '5432',
        'database' => 'mucrm',
        'username' => 'postgres',
        'password' => '123456',
      ],
    ],
  ],
  'mail' => 
  [
    'mailer' => 'smtp',
    'scheme' => 'null',
    'host' => 'mucrm.smtp.io',
    'port' => 2525,
    'username' => 'mucrm@gmail.com',
    'password' => '123456',
    'from' => 
    [
      'address' => 'hello@example.com',
      'name' => 'MUCRM Game Framework',
    ],
  ],
  'images' => 
  [
    'slider' => 
    [
      'width' => 733,
      'height' => 286,
    ],
    'modal' => 
    [
      'width' => 800,
      'height' => 800,
    ],
    'quality' => 80,
  ],
];
