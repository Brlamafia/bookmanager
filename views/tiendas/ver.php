<?php

declare(strict_types=1);

require __DIR__ . '/../../includes/bootstrap.php';

getOnly();
$pageTitle = 'Detalle de la tienda';
$activePage = 'tiendas';
$id = storeId($_GET['id'] ?? null);
$record = existingRecord((new Tienda(database()))->buscar($id));
require __DIR__ . '/../../includes/header.php';
?>
<div class="section-title">
    <div><h2><?= escape($record['nombre']) ?></h2></div>
    <div class="page-actions">
        <a class="btn btn-outline-secondary" href="<?= escape($baseUrl) ?>/views/tiendas/index.php">Volver</a>
        <a class="btn btn-primary" href="<?= escape($baseUrl) ?>/views/tiendas/editar.php?id=<?= escape($id) ?>"><i class="bi bi-pencil me-2"></i>Editar</a>
    </div>
</div>
<section class="panel-card">
    <dl class="row mb-0">
        <dt class="col-sm-4">Código interno</dt><dd class="col-sm-8"><?= escape($record['codigo'] ?? '—') ?></dd>
        <dt class="col-sm-4">Ciudad</dt><dd class="col-sm-8"><?= escape($record['ciudad'] ?? '—') ?></dd>
        <dt class="col-sm-4">Teléfono</dt><dd class="col-sm-8"><?= escape($record['telefono'] ?? '—') ?></dd>
        <dt class="col-sm-4">Dirección</dt><dd class="col-sm-8"><?= nl2br(escape($record['direccion'] ?? '—')) ?></dd>
        <dt class="col-sm-4">Estado</dt><dd class="col-sm-8"><?= escape($record['estado'] ?? '—') ?></dd>
    </dl>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
