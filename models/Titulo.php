<?php

declare(strict_types=1);

final class Titulo
{
    private const LISTADO =
        'SELECT t.id, t.titulo, t.tipo, t.precio, t.stock, p.nombre AS editorial
         FROM titulos t JOIN publicadores p ON p.id = t.id_pub';

    public function __construct(private PDO $pdo)
    {
    }

    public function listar(): array
    {
        return $this->pdo->query(self::LISTADO . ' ORDER BY t.id')->fetchAll();
    }

    public function listarRecientes(): array
    {
        return $this->pdo->query(self::LISTADO . ' ORDER BY t.creado_en DESC, t.id DESC LIMIT 8')->fetchAll();
    }

    public function buscar(string $id): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT t.id, t.titulo, t.id_pub, t.tipo, t.precio, t.stock, t.fecha, t.notas, p.nombre AS editorial
             FROM titulos t JOIN publicadores p ON p.id = t.id_pub WHERE t.id = :id'
        );
        $query->execute(['id' => $id]);
        return $query->fetch() ?: null;
    }

    public function crear(string $id, array $data): void
    {
        $query = $this->pdo->prepare(
            'INSERT INTO titulos (id, titulo, id_pub, tipo, precio, stock, fecha, notas)
             VALUES (:id, :titulo, :id_pub, :tipo, :precio, :stock, :fecha, :notas)'
        );
        $query->execute($data + ['id' => $id]);
    }

    public function actualizar(string $id, array $data): bool
    {
        $query = $this->pdo->prepare(
            'UPDATE titulos SET titulo = :titulo, id_pub = :id_pub, tipo = :tipo, precio = :precio,
             stock = :stock, fecha = :fecha, notas = :notas WHERE id = :id'
        );
        $query->execute($data + ['id' => $id]);
        return $query->rowCount() === 1;
    }

    public function eliminar(string $id): bool
    {
        $query = $this->pdo->prepare('DELETE FROM titulos WHERE id = :id');
        $query->execute(['id' => $id]);
        return $query->rowCount() === 1;
    }

    public function estadisticas(): array
    {
        return $this->pdo->query(
            'SELECT COUNT(*) AS cantidad, COALESCE(SUM(stock), 0) AS unidades,
                    COALESCE(SUM(precio * stock), 0.00) AS valor FROM titulos'
        )->fetch();
    }
}
