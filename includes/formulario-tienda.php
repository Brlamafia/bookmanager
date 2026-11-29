<?php require __DIR__ . '/header.php'; ?>
<div class="section-title">
    <div><h2><?= $editing ? 'Editar tienda' : 'Registrar tienda' ?></h2><p><?= $editing ? 'Actualiza los datos del establecimiento seleccionado.' : 'Completa la información del nuevo establecimiento.' ?></p></div>
    <a class="btn btn-outline-secondary" href="<?= escape($baseUrl) ?>/views/tiendas/index.php">Cancelar</a>
</div>
<form class="panel-card needs-validation" method="post" novalidate>
    <?= csrfField() ?>
    <div class="row g-4">
        <div class="col-md-7">
            <label class="form-label" for="nombre">Nombre de la tienda</label>
            <input class="form-control <?= invalidClass($errors, 'nombre') ?>" id="nombre" name="nombre" value="<?= escape($values['nombre']) ?>" placeholder="Ej. Librería Central" required aria-describedby="nombre-error">
            <?= fieldFeedback($errors, 'nombre', 'Escribe el nombre de la tienda.') ?>
        </div>
        <div class="col-md-5">
            <label class="form-label" for="codigo">Código interno</label>
            <input class="form-control <?= invalidClass($errors, 'codigo') ?>" id="codigo" name="codigo" value="<?= escape($values['codigo']) ?>" placeholder="ST-004" maxlength="24" aria-describedby="codigo-error">
            <?= fieldFeedback($errors, 'codigo') ?>
            <div class="form-note mt-2">Se utilizará para reportes internos.</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="ciudad">Ciudad</label>
            <input class="form-control <?= invalidClass($errors, 'ciudad') ?>" id="ciudad" name="ciudad" value="<?= escape($values['ciudad']) ?>" placeholder="Santo Domingo" required aria-describedby="ciudad-error">
            <?= fieldFeedback($errors, 'ciudad', 'Indica una ciudad.') ?>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="telefono">Teléfono</label>
            <input class="form-control <?= invalidClass($errors, 'telefono') ?>" id="telefono" name="telefono" type="tel" value="<?= escape($values['telefono']) ?>" placeholder="809-555-0100" maxlength="20" aria-describedby="telefono-error">
            <?= fieldFeedback($errors, 'telefono') ?>
        </div>
        <?php if ($editing): ?>
            <div class="col-md-5">
                <label class="form-label" for="estado">Estado</label>
                <select class="form-select <?= invalidClass($errors, 'estado') ?>" id="estado" name="estado" required aria-describedby="estado-error">
                    <?php if (!in_array($values['estado'], STORE_STATES, true)): ?><option value="" selected>Seleccionar estado</option><?php endif; ?>
                    <?php foreach (STORE_STATES as $state): ?>
                        <option value="<?= escape($state) ?>" <?= $values['estado'] === $state ? 'selected' : '' ?>><?= escape($state) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= fieldFeedback($errors, 'estado', 'Selecciona un estado.', $values['estado']) ?>
            </div>
        <?php endif; ?>
        <div class="col-12">
            <label class="form-label" for="direccion">Dirección</label>
            <textarea class="form-control <?= invalidClass($errors, 'direccion') ?>" id="direccion" name="direccion" rows="3" placeholder="Calle, número y sector" aria-describedby="direccion-error"><?= escape($values['direccion']) ?></textarea>
            <?= fieldFeedback($errors, 'direccion') ?>
        </div>
    </div>
    <div class="d-flex justify-content-end gap-2 border-top mt-4 pt-4">
        <a class="btn btn-outline-secondary" href="<?= escape($baseUrl) ?>/views/tiendas/index.php">Volver</a>
        <button class="btn btn-primary px-4" type="submit"><i class="bi <?= $editing ? 'bi-floppy' : 'bi-check2' ?> me-2"></i><?= $editing ? 'Guardar cambios' : 'Guardar tienda' ?></button>
    </div>
</form>
<?php require __DIR__ . '/footer.php'; ?>
