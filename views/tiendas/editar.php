<?php

declare(strict_types=1);

require __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Editar tienda';
$activePage = 'tiendas';
$editing = true;
$errors = [];
$id = storeId($_GET['id'] ?? null);
if ($method === 'POST') {
    verifyCsrf();
}
$model = new Tienda(database());
$values = existingRecord($model->buscar($id));
if ($method === 'POST') {
    $values = readFields([...['nombre', 'codigo', 'ciudad', 'telefono', 'direccion'], 'estado'], $errors);
    $data = validateStore($values, $errors);
    $update = static function () use ($model, $id, $data): void {
        if (!$model->actualizar($id, $data)) {
            requestError(404, 'El registro solicitado ya no existe.');
        }
    };
    if (saveForm($update, $errors, [1062 => ['codigo' => 'Ya existe una tienda con ese código.']])) {
        successRedirect($baseUrl, $activePage, 'La tienda se actualizó correctamente.');
    }
    http_response_code(422);
}
require __DIR__ . '/../../includes/formulario-tienda.php';
