<?php

declare(strict_types=1);

final class Database
{
    public function __construct(private array $config)
    {
    }

    public function connection(): PDO
    {
        $host = $this->config['DB_HOST'];
        $port = $this->config['DB_PORT'];
        $database = $this->config['DB_NAME'];
        $username = $this->config['DB_USER'];
        $password = $this->config['DB_PASSWORD'];

        if (!is_string($host) || !preg_match('/\A[A-Za-z0-9.-]+\z/', $host)
            || filter_var($port, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]) === false
            || !is_string($database) || !preg_match('/\A[A-Za-z0-9_]+\z/', $database)
            || !is_string($username) || $username === '' || !is_string($password)
            || ($this->config['APP_ENV'] !== 'local' && $password === '')) {
            throw new RuntimeException('Configuracion MySQL incompleta o invalida.');
        }

        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
        return new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_FOUND_ROWS => true,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET SESSION sql_mode = 'STRICT_ALL_TABLES,NO_ZERO_DATE,NO_ZERO_IN_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'",
        ]);
    }
}
