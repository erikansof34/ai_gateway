<?php
// Lightweight front controller to render the AdminLTE views without CI bootstrap.
// Intended for local preview; replace with CodeIgniter routing when backend is ready.

define('APPPATH', __DIR__ . '/application/');
require_once APPPATH . 'helpers/common.php';

$routes = [
    'dashboard' => APPPATH . 'views/modules/dashboard.php',
    'domains'   => APPPATH . 'views/modules/domains.php',
    'tasks'     => APPPATH . 'views/modules/tasks.php',
    'models'    => APPPATH . 'views/modules/models.php',
    'routing'   => APPPATH . 'views/modules/routing.php',
    'usage'     => APPPATH . 'views/modules/usage.php',
];

$page = isset($_GET['page']) ? strtolower($_GET['page']) : 'dashboard';

if (!array_key_exists($page, $routes)) {
    http_response_code(404);
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>404</title></head><body style="font-family:Arial;padding:40px;">';
    echo '<h1>404 - Vista no encontrada</h1>';
    echo '<p>La ruta solicitada no existe. Usa <a href="' . base_url('index.php?page=dashboard') . '">Dashboard</a>.</p>';
    echo '</body></html>';
    exit;
}

include $routes[$page];
