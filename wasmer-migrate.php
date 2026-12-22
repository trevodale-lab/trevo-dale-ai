<?php

use Symfony\Component\Console\Input\ArrayInput;

$databasePath = getenv('DB_DATABASE') ?: '/data/database.sqlite';

if ($databasePath !== ':memory:') {
    $databaseDirectory = dirname($databasePath);

    if (! is_dir($databaseDirectory) && ! mkdir($databaseDirectory, 0775, true) && ! is_dir($databaseDirectory)) {
        throw new RuntimeException("Could not create the SQLite directory: {$databaseDirectory}");
    }

    if (! is_file($databasePath) && ! touch($databasePath)) {
        throw new RuntimeException("Could not create the SQLite database: {$databasePath}");
    }
}

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';

exit($app->handleCommand(new ArrayInput([
    'command' => 'migrate',
    '--force' => true,
])));
