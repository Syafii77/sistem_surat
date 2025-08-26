<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('surat', 'Surat::index');
$routes->get('surat/create', 'Surat::create');
$routes->post('surat/create', 'Surat::create');
$routes->get('surat/edit/(:num)', 'Surat::edit/$1');
$routes->post('surat/edit/(:num)', 'Surat::edit/$1');
$routes->get('surat/delete/(:num)', 'Surat::delete/$1');
$routes->get('surat/view/(:num)', 'Surat::view/$1');
