<?php

declare(strict_types=1);

require __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Nueva tienda';
$activePage = 'tiendas';
$editing = false;
$errors = [];
$values = ['nombre' => '', 'codigo' => '', 'ciudad' => '', 'telefono' => '', 'direccion' => '', 'estado' => 'Activa'];

if ($method === 'POST') {
    verifyCsrf();
}
$model = new Tienda(database());

if ($method === 'POST') {
    $values = readFields(['nombre', 'codigo', 'ciudad', 'telefono', 'direccion'], $errors);
    $values['estado'] = 'Activa';
    $data = validateStore($values, $errors);
    if (saveForm(fn () => $model->crear($data), $errors, [1062 => ['codigo' => 'Ya existe una tienda con ese código.']])) {
        successRedirect($baseUrl, $activePage, 'La tienda se registró correctamente.');
    }
    http_response_code(422);
}
require __DIR__ . '/../../includes/formulario-tienda.php';
