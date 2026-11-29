<?php

declare(strict_types=1);

require __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Eliminar tienda';
$activePage = 'tiendas';
$id = storeId($_GET['id'] ?? null);
if ($method === 'POST') {
    verifyCsrf();
}
$model = new Tienda(database());

if ($method === 'POST') {
    if (!$model->eliminar($id)) {
        requestError(404, 'El registro solicitado ya no existe.');
    }
    successRedirect($baseUrl, $activePage, 'La tienda se eliminó correctamente.');
}

$record = existingRecord($model->buscar($id));
require __DIR__ . '/../../includes/header.php';
?>
<div class="mx-auto" style="max-width:650px">
    <section class="panel-card text-center py-5">
        <span class="metric-icon mx-auto mb-3" style="color:#b42318;background:#feeceb"><i class="bi bi-trash3"></i></span>
        <h2 class="h4">¿Eliminar esta tienda?</h2>
        <p class="text-secondary">Se eliminará <strong><?= escape($record['nombre']) ?></strong> del directorio. Esta acción es permanente.</p>
        <form method="post" class="d-flex justify-content-center gap-2 mt-4">
            <?= csrfField() ?>
            <a class="btn btn-outline-secondary" href="<?= escape($baseUrl) ?>/views/tiendas/index.php">Conservar tienda</a>
            <button class="btn btn-danger" type="submit">Eliminar tienda</button>
        </form>
    </section>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
