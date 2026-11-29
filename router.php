<?php

declare(strict_types=1);

// En desarrollo, el servidor integrado no aplica .htaccess.
$root = str_replace('\\', '/', realpath(__DIR__));
$documentRoot = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$prefix = substr($root, strlen($documentRoot));
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = is_string($requestPath) ? rawurldecode($requestPath) : '';

if (!str_starts_with($path, $prefix . '/') && $path !== $prefix) {
    http_response_code(404);
    return true;
}

$route = substr($path, strlen($prefix));
if ($route === '' || $route === '/') {
    $_SERVER['SCRIPT_NAME'] = $prefix . '/index.php';
    require __DIR__ . '/index.php';
    return true;
}
if (preg_match('~\A/(?:index\.php|views/(?:tiendas|titulos)/(?:index|crear|ver|editar|eliminar)\.php|assets/(?:css/app\.css|js/app\.js))\z~', $route)) {
    return false;
}

http_response_code(404);
return true;
