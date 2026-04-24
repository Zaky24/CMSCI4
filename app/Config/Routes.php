<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Shield auth routes
service('auth')->routes($routes);

// Protected routes
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Fruits CRUD
    $routes->get('fruits', 'FruitController::index');
    $routes->get('fruits/create', 'FruitController::create');
    $routes->post('fruits/store', 'FruitController::store');
    $routes->get('fruits/edit/(:num)', 'FruitController::edit/$1');
    $routes->post('fruits/update/(:num)', 'FruitController::update/$1');
    $routes->post('fruits/delete/(:num)', 'FruitController::delete/$1');
    $routes->post('fruits/update-stock/(:num)', 'FruitController::updateStock/$1');

    // Stock Logs
    $routes->get('stock-logs', 'StockLogController::index');
});
