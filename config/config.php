<?php
declare(strict_types=1);

return [
    'app_name' => 'GoColis',
    'debug' => false,
    'base_url' => '/gocolis/public',
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'gocolis_db',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4',
    ],
    'session' => [
        'name' => 'gocolis_session',
    ],
];
