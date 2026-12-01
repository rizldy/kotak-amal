<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Dashboard::index');
$routes->get('rekapan', 'Rekapan::index');
$routes->post('api/kirim-sensor', 'Api::kirimSensor');
$routes->get('api/get-live', 'Api::getLive');
