<?php

declare(strict_types=1);

final class Publicador
{
    public function __construct(private PDO $pdo)
    {
    }

    public function listar(): array
    {
        return $this->pdo->query('SELECT id, nombre FROM publicadores ORDER BY nombre')->fetchAll();
    }

    public function buscar(string $id): ?array
    {
        $query = $this->pdo->prepare('SELECT id, nombre FROM publicadores WHERE id = :id');
        $query->execute(['id' => $id]);
        return $query->fetch() ?: null;
    }

    public function existe(string $id): bool
    {
        return $this->buscar($id) !== null;
    }
}
