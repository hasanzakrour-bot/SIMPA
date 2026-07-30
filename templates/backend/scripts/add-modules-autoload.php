<?php

declare(strict_types=1);

$composerPath = __DIR__ . '/composer.json';

if (! file_exists($composerPath)) {
    fwrite(STDERR, "composer.json not found.\n");
    exit(1);
}

$data = json_decode((string) file_get_contents($composerPath), true, 512, JSON_THROW_ON_ERROR);
$data['autoload']['psr-4']['Modules\\'] = 'Modules/';

file_put_contents(
    $composerPath,
    json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL
);
