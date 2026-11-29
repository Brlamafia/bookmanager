<?php

declare(strict_types=1);

const APP_NAME = 'BookManager';
const APP_TAGLINE = 'Biblioteca organizada, decisiones más claras';

function appSettings(): array
{
    static $settings;
    if ($settings !== null) {
        return $settings;
    }

    $defaults = [
        'APP_ENV' => 'production',
        'DB_HOST' => '127.0.0.1',
        'DB_PORT' => '3306',
        'DB_NAME' => 'dblibreria',
        'DB_USER' => null,
        'DB_PASSWORD' => null,
        'BOOKMANAGER_REQUIRE_AUTH' => '0',
        'BOOKMANAGER_ADMIN_USER' => null,
        'BOOKMANAGER_ADMIN_PASSWORD_HASH' => null,
    ];
    $envFile = dirname(__DIR__) . '/.env';
    $localFile = __DIR__ . '/local.php';
    $env = is_file($envFile) ? @parse_ini_file($envFile, false, INI_SCANNER_RAW) : [];
    $local = is_file($localFile) ? require $localFile : [];
    if (!is_array($env) || !is_array($local)) {
        throw new RuntimeException('Configuracion de BookManager invalida.');
    }

    $settings = $defaults;
    foreach ($defaults as $key => $default) {
        $value = getenv($key);
        $settings[$key] = $value !== false ? $value : ($local[$key] ?? $env[$key] ?? $default);
    }
    $requireAuth = filter_var($settings['BOOKMANAGER_REQUIRE_AUTH'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    if ($requireAuth === null) {
        throw new RuntimeException('BOOKMANAGER_REQUIRE_AUTH debe ser un valor booleano.');
    }
    $settings['BOOKMANAGER_REQUIRE_AUTH'] = $requireAuth;
    return $settings;
}

