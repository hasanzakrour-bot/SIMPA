<?php

declare(strict_types=1);

$primaryDatabase = 'simpa_db';
$testingDatabase = 'simpa_test';

if ($testingDatabase === $primaryDatabase || ! str_ends_with($testingDatabase, '_test')) {
    throw new RuntimeException('Unsafe PHPUnit database configuration. Tests must use a dedicated *_test database.');
}

$testingEnvironment = [
    'APP_ENV' => 'testing',
    'APP_KEY' => '',
    'DB_CONNECTION' => 'mysql',
    'DB_HOST' => 'mysql',
    'DB_PORT' => '3306',
    'DB_DATABASE' => $testingDatabase,
    'DB_USERNAME' => 'simpa',
    'DB_PASSWORD' => 'simpa_secret',
    'CACHE_DRIVER' => 'array',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'BROADCAST_DRIVER' => 'log',
    'BROADCAST_CONNECTION' => 'log',
    'MAIL_MAILER' => 'array',
];

foreach ($testingEnvironment as $name => $value) {
    putenv($name.'='.$value);
    $_ENV[$name] = $value;
    $_SERVER[$name] = $value;
}

require __DIR__.'/../vendor/autoload.php';