<?php

declare(strict_types=1);

require __DIR__ . '/../../includes/bootstrap.php';

getOnly();
$pageTitle = 'Detalle del título';
$activePage = 'titulos';
$id = titleId($_GET['id'] ?? null);
$record = existingRecord((new Titulo(database()))->buscar($id));
require __DIR__ . '/../../includes/header.php';
?>
<div class="section-title">
    <div><h2><?= escape($record['titulo']) ?></h2></div>
    <div class="page-actions">
        <a class="btn btn-outline-secondary" href="<?= escape($baseUrl) ?>/views/titulos/index.php">Volver</a>
        <a class="btn btn-primary" href="<?= escape($baseUrl) ?>/views/titulos/editar.php?id=<?= escape($id) ?>"><i class="bi bi-pencil me-2"></i>Editar</a>
    </div>
</div>
<section class="panel-card">
    <dl class="row mb-0">
        <dt class="col-sm-4">Código</dt><dd class="col-sm-8"><?= escape($record['id'] ?? '—') ?></dd>
        <dt class="col-sm-4">Editorial</dt><dd class="col-sm-8"><?= escape($record['editorial'] ?? '—') ?></dd>
        <dt class="col-sm-4">Categoría</dt><dd class="col-sm-8"><?= escape($record['tipo'] ?? '—') ?></dd>
        <dt class="col-sm-4">Precio</dt><dd class="col-sm-8"><?= money($record['precio']) ?></dd>
        <dt class="col-sm-4">Stock</dt><dd class="col-sm-8"><?= escape($record['stock'] ?? '—') ?></dd>
        <dt class="col-sm-4">Fecha de publicación</dt><dd class="col-sm-8"><?= escape($record['fecha'] ?? '—') ?></dd>
        <dt class="col-sm-4">Notas internas</dt><dd class="col-sm-8"><?= nl2br(escape($record['notas'] ?? '—')) ?></dd>
    </dl>
</section>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
