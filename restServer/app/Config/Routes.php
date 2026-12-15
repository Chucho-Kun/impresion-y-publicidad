<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->match(['GET', 'POST'], '/', 'Welcome::index');
$routes->match(['GET', 'POST'], 'Welcome', 'Welcome::index');
$routes->match(['GET', 'POST'], 'Welcome/index', 'Welcome::index');

$routes->get('Consultas/saludo', 'Consultas::saludo_get');
$routes->get('Consultas/todos', 'Consultas::todos_get');
$routes->get('Consultas/categorias', 'Consultas::categorias_get');

$routes->post('Consultas/registro', 'Consultas::registro_post');
$routes->post('Consultas/buscador', 'Consultas::buscador_post');
$routes->post('Consultas/guardaHistorial', 'Consultas::guardaHistorial_post');
$routes->post('Consultas/leeHistorial', 'Consultas::leeHistorial_post');
