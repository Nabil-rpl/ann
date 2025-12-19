<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('ann/profile', 'Profile::index');
$routes->get('ann/program', 'Program::index');
$routes->get('ann/kontak', 'Kontak::index');
$routes->get('ann/pendaftaran', 'Pendaftaran::index');
