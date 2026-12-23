<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/bootstrap.php';

use App\Core\Session;

Session::start();

/** @var \App\Core\Router $router */
$router = require BASE_PATH . '/routes/web.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = current_path();

$router->dispatch($method, $path);
