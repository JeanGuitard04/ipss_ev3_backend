<?php
define('BASE_PATH', dirname(__DIR__));

// CORS y headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Content-Type: application/json');

require_once BASE_PATH . '/src/router.php';
require_once BASE_PATH . '/src/controllers/InsumoController.php';
require_once BASE_PATH . '/src/controllers/TallerController.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$base = '/backend';
if (strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base));
}
if ($uri === '' || $uri === false) {
    $uri = '/insumos'; // Ruta por defecto
}

$router = new Router();

// Default: si accede a la raíz, muestra insumos
$router->add('GET', '#^/?$#', function() {
    $controller = new InsumoController();
    $controller->index();
});

// Insumos
$router->add('GET', '#^/insumos/?$#', function() {
    $controller = new InsumoController();
    $controller->index();
});
$router->add('GET', '#^/insumos/(\d+)/?$#', function($id) {
    $controller = new InsumoController();
    $controller->show((int)$id);
});
$router->add('POST', '#^/insumos/?$#', function() {
    $controller = new InsumoController();
    $controller->store();
});
$router->add('PUT', '#^/insumos/(\d+)/?$#', function($id) {
    $controller = new InsumoController();
    $controller->update((int)$id);
});
$router->add('DELETE', '#^/insumos/(\d+)/?$#', function($id) {
    $controller = new InsumoController();
    $controller->destroy((int)$id);
});

// Talleres
$router->add('GET', '#^/talleres/?$#', function() {
    $controller = new TallerController();
    $controller->index();
});
$router->add('GET', '#^/talleres/(\d+)/?$#', function($id) {
    $controller = new TallerController();
    $controller->show((int)$id);
});
$router->add('POST', '#^/talleres/?$#', function() {
    $controller = new TallerController();
    $controller->store();
});
$router->add('PUT', '#^/talleres/(\d+)/?$#', function($id) {
    $controller = new TallerController();
    $controller->update((int)$id);
});
$router->add('DELETE', '#^/talleres/(\d+)/?$#', function($id) {
    $controller = new TallerController();
    $controller->destroy((int)$id);
});

$router->dispatch($method, $uri);
