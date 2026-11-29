<?php

declare(strict_types=1);

require __DIR__ . '/../../includes/bootstrap.php';

$pageTitle = 'Nuevo título';
$activePage = 'titulos';
$editing = false;
$errors = [];
$values = ['titulo' => '', 'codigo' => '', 'id_pub' => '', 'tipo' => 'Tecnología', 'precio' => '', 'stock' => 0, 'fecha' => '', 'notas' => ''];

if ($method === 'POST') {
    verifyCsrf();
}
$model = new Titulo(database());
$publishers = new Publicador(database());

if ($method === 'POST') {
    $values = readFields([...['titulo', 'id_pub', 'tipo', 'precio', 'stock', 'fecha', 'notas'], 'codigo'], $errors);
    $data = validateTitle($values, $errors);
    if (!isset($errors['id_pub']) && !$publishers->existe($data['id_pub'])) {
        $errors['id_pub'] = 'La editorial seleccionada no existe.';
    }
    if (saveForm(fn () => $model->crear(strtoupper($values['codigo']), $data), $errors, [1062 => ['codigo' => 'Ya existe un título con ese código.'], 1452 => ['id_pub' => 'La editorial seleccionada ya no está disponible.']])) {
        successRedirect($baseUrl, $activePage, 'El título se registró correctamente.');
    }
    http_response_code(422);
}
$publisherOptions = $publishers->listar();
require __DIR__ . '/../../includes/formulario-titulo.php';
