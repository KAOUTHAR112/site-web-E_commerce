<?php

declare(strict_types=1);

/**
 * Ouvre une connexion MySQL configurée par variables d'environnement
 * ou, en local, par les valeurs par défaut de XAMPP.
 */
function connectMaBasi(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $config = [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('DB_PORT') ?: 3306),
        'database' => getenv('DB_NAME') ?: 'projects',
        'username' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
    ];

    $localConfig = __DIR__ . '/config.php';
    if (is_file($localConfig)) {
        $overrides = require $localConfig;
        if (is_array($overrides)) {
            $config = array_merge($config, $overrides);
        }
    }

    try {
        $connection = new mysqli(
            (string) $config['host'],
            (string) $config['username'],
            (string) $config['password'],
            (string) $config['database'],
            (int) $config['port']
        );
        $connection->set_charset('utf8mb4');

        return $connection;
    } catch (mysqli_sql_exception $exception) {
        error_log('Database connection failed: ' . $exception->getMessage());
        http_response_code(500);
        exit('Connexion à la base de données impossible. Vérifiez la configuration locale.');
    }
}
