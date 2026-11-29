<?php

declare(strict_types=1);

ini_set('display_errors', '0');
ini_set('zend.exception_ignore_args', '1');

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Tienda.php';
require_once __DIR__ . '/../models/Titulo.php';
require_once __DIR__ . '/../models/Publicador.php';

set_exception_handler(static function (Throwable $error): never {
    $code = $error instanceof PDOException ? ' SQLSTATE=' . $error->getCode() : '';
    error_log('BookManager: ' . get_class($error) . $code . ' en ' . basename($error->getFile()) . ':' . $error->getLine());
    requestError(500, 'No se pudo completar la solicitud. Intenta de nuevo más tarde.');
});

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; script-src 'self' https://cdn.jsdelivr.net; "
    . "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://fonts.googleapis.com; "
    . "font-src 'self' https://cdn.jsdelivr.net https://fonts.gstatic.com; img-src 'self' data:; "
    . "base-uri 'none'; object-src 'none'; frame-ancestors 'none'; form-action 'self'");

$script = $_SERVER['SCRIPT_NAME'] ?? '';
$baseUrl = preg_replace('~/(?:views/(?:tiendas|titulos)/)?[^/]+\.php\z~', '', $script);
if (!is_string($baseUrl) || !preg_match('~\A(?:/[A-Za-z0-9._%-]+)*\z~', $baseUrl)) {
    requestError(400, 'La ruta de la aplicación no es válida.');
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$settings = appSettings();
$https = in_array(strtolower((string) ($_SERVER['HTTPS'] ?? '')), ['on', '1'], true);
$development = PHP_SAPI === 'cli-server' && $settings['APP_ENV'] === 'local'
    && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);

if (!$development) {
    if (!$https) {
        requestError(403, 'El panel requiere una conexión HTTPS.');
    }
}

if (!$development && $settings['BOOKMANAGER_REQUIRE_AUTH']) {
    $user = $settings['BOOKMANAGER_ADMIN_USER'];
    $hash = $settings['BOOKMANAGER_ADMIN_PASSWORD_HASH'];
    if (!is_string($user) || $user === '' || !is_string($hash) || password_get_info($hash)['algo'] === null) {
        requestError(503, 'El acceso administrativo requiere configuración.');
    }
    $authUser = $_SERVER['PHP_AUTH_USER'] ?? null;
    $authPassword = $_SERVER['PHP_AUTH_PW'] ?? null;
    if (!is_string($authUser) || !is_string($authPassword)
        || !hash_equals($user, $authUser) || !password_verify($authPassword, $hash)) {
        header('WWW-Authenticate: Basic realm="BookManager", charset="UTF-8"');
        requestError(401, 'Ingresa las credenciales del administrador.');
    }
}

if (!in_array($method, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    requestError(405, 'Método HTTP no permitido.');
}

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_cache_limiter('');
session_name('BookManagerSession');
if (!session_start([
    'cookie_path' => $baseUrl . '/',
    'cookie_secure' => $https,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
])) {
    throw new RuntimeException('No se pudo iniciar la sesion.');
}

function database(): PDO
{
    static $connection;
    return $connection ??= (new Database(appSettings()))->connection();
}
