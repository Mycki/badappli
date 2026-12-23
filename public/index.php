<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/Core/config.php';
require_once __DIR__ . '/../app/Core/db.php';
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Core/View.php';
require_once __DIR__ . '/../app/Controllers/HomeController.php';

init_database();

$router = new App\Core\Router();
$router->get('/', [new App\Controllers\HomeController(), 'index']);
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$result = $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', rtrim($path, '/') ?: '/');
if (is_string($result)) echo $result;
