<?php

declare(strict_types=1);

require __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Editar título';
$activePage = 'titulos';
$editing = true;
$errors = [];
$id = titleId($_GET['id'] ?? null);
if ($method === 'POST') {
    verifyCsrf();
}
$model = new Titulo(database());
$publishers = new Publicador(database());
$values = existingRecord($model->buscar($id));
if ($method === 'POST') {
    $values = readFields(['titulo', 'id_pub', 'tipo', 'precio', 'stock', 'fecha', 'notas'], $errors);
    $data = validateTitle($values, $errors);
    if (!isset($errors['id_pub']) && !$publishers->existe($data['id_pub'])) {
        $errors['id_pub'] = 'La editorial seleccionada no existe.';
    }
    $update = static function () use ($model, $id, $data): void {
        if (!$model->actualizar($id, $data)) {
            requestError(404, 'El registro solicitado ya no existe.');
        }
    };
    if (saveForm($update, $errors, [1452 => ['id_pub' => 'La editorial seleccionada ya no está disponible.']])) {
        successRedirect($baseUrl, $activePage, 'El título se actualizó correctamente.');
    }
    http_response_code(422);
}
$values['codigo'] = $id;
$publisherOptions = $publishers->listar();
require __DIR__ . '/../../includes/formulario-titulo.php';
