<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'PostController::index');
$routes->post('/store', 'PostController::store');
$routes->get('/analisis', 'PostController::analisis');
$routes->get('/delete/(:num)', 'PostController::delete/$1');