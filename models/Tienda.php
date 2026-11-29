<?php

declare(strict_types=1);

final class Tienda
{
    public function __construct(private PDO $pdo)
    {
    }

    public function listar(): array
    {
        return $this->pdo->query('SELECT id, codigo, nombre, ciudad, telefono, estado FROM tiendas ORDER BY id')->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $query = $this->pdo->prepare('SELECT id, codigo, nombre, ciudad, telefono, direccion, estado FROM tiendas WHERE id = :id');
        $query->execute(['id' => $id]);
        return $query->fetch() ?: null;
    }

    public function crear(array $data): void
    {
        $query = $this->pdo->prepare(
            'INSERT INTO tiendas (codigo, nombre, ciudad, telefono, direccion, estado)
             VALUES (:codigo, :nombre, :ciudad, :telefono, :direccion, :estado)'
        );
        $query->execute($data);
    }

    public function actualizar(int $id, array $data): bool
    {
        $query = $this->pdo->prepare(
            'UPDATE tiendas SET codigo = :codigo, nombre = :nombre, ciudad = :ciudad,
             telefono = :telefono, direccion = :direccion, estado = :estado WHERE id = :id'
        );
        $query->execute($data + ['id' => $id]);
        return $query->rowCount() === 1;
    }

    public function eliminar(int $id): bool
    {
        $query = $this->pdo->prepare('DELETE FROM tiendas WHERE id = :id');
        $query->execute(['id' => $id]);
        return $query->rowCount() === 1;
    }

    public function contarActivas(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM tiendas WHERE estado = 'Activa'")->fetchColumn();
    }
}
