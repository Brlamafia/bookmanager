<?php require __DIR__ . '/header.php'; ?>
<div class="section-title">
    <div><h2><?= $editing ? 'Editar título' : 'Registrar título' ?></h2><p><?= $editing ? 'Actualiza la información editorial y comercial.' : 'Agrega un libro y su información comercial.' ?></p></div>
    <a class="btn btn-outline-secondary" href="<?= escape($baseUrl) ?>/views/titulos/index.php">Cancelar</a>
</div>
<form class="panel-card needs-validation" method="post" novalidate>
    <?= csrfField() ?>
    <div class="row g-4">
        <div class="col-md-8">
            <label class="form-label" for="titulo">Título del libro</label>
            <input class="form-control <?= invalidClass($errors, 'titulo') ?>" id="titulo" name="titulo" value="<?= escape($values['titulo']) ?>" placeholder="Ej. Fundamentos de bases de datos" required aria-describedby="titulo-error">
            <?= fieldFeedback($errors, 'titulo', 'Escribe el título del libro.') ?>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="codigo">Código</label>
            <input class="form-control <?= invalidClass($errors, 'codigo') ?>" id="codigo" <?= $editing ? 'readonly' : 'name="codigo" required' ?> value="<?= escape($values['codigo']) ?>" placeholder="BU1032" maxlength="24" aria-describedby="codigo-error">
            <?= fieldFeedback($errors, 'codigo', 'Ingresa el código del título.') ?>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="id_pub">Editorial</label>
            <select class="form-select <?= invalidClass($errors, 'id_pub') ?>" id="id_pub" name="id_pub" required aria-describedby="id_pub-error">
                <option value="">Seleccionar editorial</option>
                <?php foreach ($publisherOptions as $publisher): ?>
                    <option value="<?= escape($publisher['id']) ?>" <?= strcasecmp($values['id_pub'], $publisher['id']) === 0 ? 'selected' : '' ?>><?= escape($publisher['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
            <?= fieldFeedback($errors, 'id_pub', 'Selecciona una editorial.', $values['id_pub']) ?>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="tipo">Categoría</label>
            <select class="form-select <?= invalidClass($errors, 'tipo') ?>" id="tipo" name="tipo" required aria-describedby="tipo-error">
                <?php if (!in_array($values['tipo'], TITLE_TYPES, true)): ?><option value="" selected>Seleccionar categoría</option><?php endif; ?>
                <?php foreach (TITLE_TYPES as $type): ?>
                    <option value="<?= escape($type) ?>" <?= $values['tipo'] === $type ? 'selected' : '' ?>><?= escape($type) ?></option>
                <?php endforeach; ?>
            </select>
            <?= fieldFeedback($errors, 'tipo', 'Selecciona una categoría.', $values['tipo']) ?>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="precio">Precio</label>
            <div class="input-group has-validation">
                <span class="input-group-text">RD$</span>
                <input class="form-control <?= invalidClass($errors, 'precio') ?>" id="precio" name="precio" type="number" min="0" max="99999999.99" step="0.01" value="<?= escape($values['precio']) ?>" required aria-describedby="precio-error">
                <?= fieldFeedback($errors, 'precio', 'Indica un precio válido.', $values['precio']) ?>
            </div>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="stock"><?= $editing ? 'Stock' : 'Stock inicial' ?></label>
            <input class="form-control <?= invalidClass($errors, 'stock') ?>" id="stock" name="stock" type="number" min="0" max="4294967295" step="1" value="<?= escape($values['stock']) ?>" required aria-describedby="stock-error">
            <?= fieldFeedback($errors, 'stock', 'Indica una cantidad entera.', $values['stock']) ?>
        </div>
        <div class="col-md-4">
            <label class="form-label" for="fecha">Fecha de publicación</label>
            <input class="form-control <?= invalidClass($errors, 'fecha') ?>" id="fecha" name="fecha" type="date" min="1000-01-01" max="9999-12-31" value="<?= escape($values['fecha']) ?>" aria-describedby="fecha-error">
            <?= fieldFeedback($errors, 'fecha', 'Indica una fecha válida.', $values['fecha']) ?>
        </div>
        <div class="col-12">
            <label class="form-label" for="notas">Notas internas</label>
            <textarea class="form-control <?= invalidClass($errors, 'notas') ?>" id="notas" name="notas" rows="3" placeholder="Detalles opcionales sobre la edición" aria-describedby="notas-error"><?= escape($values['notas']) ?></textarea>
            <?= fieldFeedback($errors, 'notas') ?>
        </div>
    </div>
    <div class="d-flex justify-content-end gap-2 border-top mt-4 pt-4">
        <a class="btn btn-outline-secondary" href="<?= escape($baseUrl) ?>/views/titulos/index.php">Volver</a>
        <button class="btn btn-primary px-4" type="submit"><i class="bi <?= $editing ? 'bi-floppy' : 'bi-check2' ?> me-2"></i><?= $editing ? 'Guardar cambios' : 'Guardar título' ?></button>
    </div>
</form>
<?php require __DIR__ . '/footer.php'; ?>
