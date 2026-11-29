<?php

declare(strict_types=1);

const STORE_STATES = ['Activa', 'Revisión', 'Inactiva'];
const TITLE_TYPES = ['Tecnología', 'Narrativa', 'Negocios', 'Educación'];

function escape(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(string|int $value): string
{
    [$whole, $cents] = array_pad(explode('.', (string) $value, 2), 2, '');
    return 'RD$ ' . preg_replace('/\B(?=(?:\d{3})+(?!\d))/', ',', $whole) . '.' . str_pad($cents, 2, '0');
}

function requestError(int $status, string $message): never
{
    http_response_code($status);
    header('Content-Type: text/plain; charset=utf-8');
    exit($message);
}

function getOnly(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        header('Allow: GET, HEAD');
        requestError(405, 'Método HTTP no permitido.');
    }
}

function csrfField(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . escape($_SESSION['csrf']) . '">';
}

function verifyCsrf(): void
{
    $token = $_POST['csrf'] ?? null;
    if (!is_string($token) || !isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        requestError(403, 'La solicitud no es válida. Vuelve a abrir el formulario.');
    }
}

function successRedirect(string $baseUrl, string $module, string $message): never
{
    $_SESSION['flash'][$module] = $message;
    header('Location: ' . $baseUrl . '/views/' . $module . '/index.php', true, 303);
    exit;
}

function storeId(mixed $value): int
{
    if (!is_string($value) || !preg_match('/\A[1-9][0-9]{0,9}\z/', $value)
        || (int) $value > 4294967295) {
        requestError(400, 'El identificador de tienda no es válido.');
    }
    return (int) $value;
}

function validCode(string $value): bool
{
    return preg_match('/\A[A-Za-z0-9][A-Za-z0-9-]{0,23}\z/', $value) === 1;
}

function titleId(mixed $value): string
{
    if (!is_string($value) || !validCode($value)) {
        requestError(400, 'El código de título no es válido.');
    }
    return strtoupper($value);
}

function existingRecord(?array $record): array
{
    return $record ?? requestError(404, 'El registro solicitado no existe.');
}

function readFields(array $fields, array &$errors): array
{
    $values = [];
    foreach ($fields as $field) {
        $raw = $_POST[$field] ?? '';
        if (!is_string($raw)) {
            $errors[$field] = 'El valor enviado para este campo no es válido.';
            $raw = '';
        }
        $values[$field] = trim($raw, " \t\n\r");
    }
    return $values;
}

function invalidClass(array $errors, string $field): string
{
    return isset($errors[$field]) ? 'is-invalid' : '';
}

function fieldFeedback(array $errors, string $field, string $default = '', string|int|null $value = null): string
{
    $message = $errors[$field] ?? $default;
    if (isset($errors[$field]) && $value !== null && $value !== '') {
        $message .= ' Valor ingresado: ' . $value;
    }
    return '<div class="invalid-feedback" id="' . escape($field) . '-error">' . escape($message) . '</div>';
}

function validateText(string $value, int $max, bool $multiline = false): bool
{
    $pattern = $multiline ? '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/' : '/[\x00-\x1F\x7F]/';
    return preg_match('/\A.{1,' . $max . '}\z/su', $value) === 1
        && preg_match('/[^\s\p{Z}\p{Cf}]/u', $value) === 1 && preg_match($pattern, $value) === 0;
}

function validateStore(array $values, array &$errors): array
{
    if (!validateText($values['nombre'], 120)) {
        $errors['nombre'] ??= 'Escribe un nombre válido de hasta 120 caracteres.';
    }
    if (!validateText($values['ciudad'], 100)) {
        $errors['ciudad'] ??= 'Escribe una ciudad válida de hasta 100 caracteres.';
    }
    if ($values['codigo'] !== '' && !validCode($values['codigo'])) {
        $errors['codigo'] ??= 'Usa hasta 24 letras, números o guiones y comienza con una letra o un número.';
    }
    $phone = $values['telefono'];
    $digits = strlen(preg_replace('/\D/', '', $phone));
    if ($phone !== '' && (strlen($phone) > 20 || $digits < 7 || $digits > 15
        || !preg_match('/\A\+?(?:[0-9]+|(?:[0-9]{1,4}[ .-]?)?\([0-9]{2,5}\)[ .-]?[0-9]+)(?:[ .-][0-9]+)*\z/', $phone))) {
        $errors['telefono'] ??= 'Escribe un teléfono de 7 a 15 dígitos y de hasta 20 caracteres.';
    }
    if ($values['direccion'] !== '' && !validateText($values['direccion'], 250, true)) {
        $errors['direccion'] ??= 'Usa una dirección válida de hasta 250 caracteres.';
    }
    if (!in_array($values['estado'], STORE_STATES, true)) {
        $errors['estado'] ??= 'Selecciona un estado válido.';
    }

    $values['codigo'] = strtoupper($values['codigo']);
    foreach (['codigo', 'telefono', 'direccion'] as $field) {
        $values[$field] = $values[$field] === '' ? null : $values[$field];
    }
    return $values;
}

function validateTitle(array $values, array &$errors): array
{
    if (array_key_exists('codigo', $values) && !validCode($values['codigo'])) {
        $errors['codigo'] ??= 'Usa hasta 24 letras, números o guiones y comienza con una letra o un número.';
    }
    if (!validateText($values['titulo'], 180)) {
        $errors['titulo'] ??= 'Escribe un título válido de hasta 180 caracteres.';
    }
    if (!validCode($values['id_pub'])) {
        $errors['id_pub'] ??= 'Selecciona una editorial válida.';
    }
    if (!in_array($values['tipo'], TITLE_TYPES, true)) {
        $errors['tipo'] ??= 'Selecciona una categoría válida.';
    }
    if (!preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $values['precio'])) {
        $errors['precio'] ??= 'Ingresa un precio entre 0 y 99999999.99 con hasta dos decimales.';
    }
    if (!preg_match('/\A[0-9]{1,10}\z/', $values['stock']) || (int) $values['stock'] > 4294967295) {
        $errors['stock'] ??= 'Ingresa un entero entre 0 y 4294967295.';
    }
    $date = $values['fecha'];
    if ($date !== '' && (!preg_match('/\A([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})\z/', $date, $parts)
        || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]))) {
        $errors['fecha'] ??= 'Ingresa una fecha de publicación válida.';
    }
    if ($values['notas'] !== '' && !validateText($values['notas'], 1000, true)) {
        $errors['notas'] ??= 'Usa un máximo de 1000 caracteres válidos.';
    }
    unset($values['codigo']);
    $values['id_pub'] = strtoupper($values['id_pub']);
    $values['stock'] = (int) $values['stock'];
    $values['fecha'] = $date === '' ? null : $date;
    $values['notas'] = $values['notas'] === '' ? null : $values['notas'];
    return $values;
}

function saveForm(callable $save, array &$errors, array $integrityErrors): bool
{
    if ($errors !== []) {
        return false;
    }
    try {
        $save();
        return true;
    } catch (PDOException $error) {
        $driverCode = $error->errorInfo[1] ?? null;
        if ($error->getCode() !== '23000' || !isset($integrityErrors[$driverCode])) {
            throw $error;
        }
        $errors += $integrityErrors[$driverCode];
        return false;
    }
}

