<?php

declare(strict_types=1);

function flowledger_config(): array
{
    $config = require __DIR__ . '/config.php';

    if (!is_array($config)) {
        throw new RuntimeException('Database configuration must return an array.');
    }

    return $config;
}

function flowledger_connection(): mysqli
{
    $config = flowledger_config();

    $connection = new mysqli(
        $config['db_host'],
        $config['db_user'],
        $config['db_password'],
        $config['db_name'],
        (int) $config['db_port']
    );

    if ($connection->connect_error) {
        throw new RuntimeException('Database connection failed: ' . $connection->connect_error);
    }

    return $connection;
}
