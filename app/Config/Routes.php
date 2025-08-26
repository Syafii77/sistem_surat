<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/', 'SuratController::dashboard');
$routes->get('/surat/masuk', 'SuratController::masuk');
$routes->get('/surat/keluar', 'SuratController::keluar');