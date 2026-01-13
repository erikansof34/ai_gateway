<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Admin::index');
$routes->get('page/(:segment)', 'Admin::page/$1');

$routes->group('api', static function (RouteCollection $routes) {
    $routes->get('domains', 'Domains::index');
    $routes->post('domains', 'Domains::store');
    $routes->put('domains/(:num)', 'Domains::update/$1');
    $routes->delete('domains/(:num)', 'Domains::delete/$1');

    $routes->get('tasks', 'AiTasks::index');
    $routes->post('tasks', 'AiTasks::store');
    $routes->put('tasks/(:num)', 'AiTasks::update/$1');
    $routes->delete('tasks/(:num)', 'AiTasks::delete/$1');

    $routes->get('models', 'AiModels::index');
    $routes->post('models', 'AiModels::store');
    $routes->put('models/(:num)', 'AiModels::update/$1');
    $routes->delete('models/(:num)', 'AiModels::delete/$1');

    $routes->get('routing', 'Routing::index');
    $routes->post('routing', 'Routing::store');
    $routes->delete('routing/(:num)', 'Routing::delete/$1');
});
