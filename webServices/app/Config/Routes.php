<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

/*
 * Plain controllers (same public behaviour as the CI3 app; no API key check).
 */
$routes->match(['GET', 'POST'], '/', 'Welcome::index');
$routes->match(['GET', 'POST'], 'Welcome', 'Welcome::index');
$routes->match(['GET', 'POST'], 'Welcome/index', 'Welcome::index');

$routes->match(['GET', 'POST'], 'Blog', 'Blog::index');
$routes->match(['GET', 'POST'], 'Blog/index', 'Blog::index');
$routes->match(['GET', 'POST'], 'Blog/comentarios/(:segment)', 'Blog::comentarios/$1');

$routes->match(['GET', 'POST'], 'Meses/mes/(:segment)', 'Meses::mes/$1');

$routes->match(['GET', 'POST'], 'Pruebasdb/eliminar', 'Pruebasdb::eliminar');
$routes->match(['GET', 'POST'], 'Pruebasdb/actualizar', 'Pruebasdb::actualizar');
$routes->match(['GET', 'POST'], 'Pruebasdb/insertar', 'Pruebasdb::insertar');
$routes->match(['GET', 'POST'], 'Pruebasdb/tabla', 'Pruebasdb::tabla');
$routes->match(['GET', 'POST'], 'Pruebasdb/clientes_beta', 'Pruebasdb::clientes_beta');
$routes->match(['GET', 'POST'], 'Pruebasdb/cliente/(:segment)', 'Pruebasdb::cliente/$1');

/*
 * REST controllers (API key + request logging via apiauth filter).
 */
$routes->group('', ['filter' => 'apiauth'], static function (RouteCollection $routes) {
    // CarritoCompra
    $routes->post('CarritoCompra/guarda', 'CarritoCompra::guarda_post');
    $routes->post('CarritoCompra/compra', 'CarritoCompra::compra_post');
    $routes->post('CarritoCompra/intercambio', 'CarritoCompra::intercambio_post');
    $routes->post('CarritoCompra/eliminaRegistro', 'CarritoCompra::eliminaRegistro_post');
    $routes->get('CarritoCompra/listaCompleta/(:segment)', 'CarritoCompra::listaCompleta_get/$1');
    $routes->post('CarritoCompra/agregaRegistro', 'CarritoCompra::agregaRegistro_post');

    // Clientes
    $routes->get('Clientes/paginar', 'Clientes::paginar_get');
    $routes->get('Clientes/paginar/(:segment)', 'Clientes::paginar_get/$1');
    $routes->get('Clientes/paginar/(:segment)/(:segment)', 'Clientes::paginar_get/$1/$2');
    $routes->put('Clientes/cliente', 'Clientes::cliente_put');
    $routes->put('Clientes/cliente/(:segment)', 'Clientes::cliente_put/$1');
    $routes->get('Clientes/cliente', 'Clientes::cliente_get');
    $routes->get('Clientes/cliente/(:segment)', 'Clientes::cliente_get/$1');
    $routes->post('Clientes/cliente', 'Clientes::cliente_post');
    $routes->post('Clientes/cliente/(:segment)', 'Clientes::cliente_post/$1');
    $routes->delete('Clientes/cliente', 'Clientes::cliente_delete');
    $routes->delete('Clientes/cliente/(:segment)', 'Clientes::cliente_delete/$1');

    // Entregas
    $routes->post('Entregas/ordenaRutas', 'Entregas::ordenaRutas_post');

    // Facturacion
    $routes->get('Facturacion/factura/(:segment)', 'Facturacion::factura_get/$1');
    $routes->get('Facturacion/perfecta/(:segment)', 'Facturacion::perfecta_get/$1');

    // Gamero
    $routes->get('Gamero/data/(:segment)', 'Gamero::data_get/$1');
    $routes->get('Gamero/listaCompleta/(:segment)', 'Gamero::listaCompleta_get/$1');
    $routes->post('Gamero/agregaRegistro', 'Gamero::agregaRegistro_post');

    // Monitoreo
    $routes->post('Monitoreo/buscador', 'Monitoreo::buscador_post');
    $routes->post('Monitoreo/clienteBusca', 'Monitoreo::clienteBusca_post');
    $routes->post('Monitoreo/venta', 'Monitoreo::venta_post');
    $routes->post('Monitoreo/ventaB', 'Monitoreo::ventaB_post');
    $routes->get('Monitoreo/estadoSuc', 'Monitoreo::estadoSuc_get');
    $routes->post('Monitoreo/upc', 'Monitoreo::upc_post');
    $routes->put('Monitoreo/upc', 'Monitoreo::upc_put');
    $routes->post('Monitoreo/guardaEntrega', 'Monitoreo::guardaEntrega_post');
    $routes->get('Monitoreo/entregas', 'Monitoreo::entregas_get');

    // Notificaciones
    $routes->get('Notificaciones/help', 'Notificaciones::help_get');

    // Precios
    $routes->post('Precios/cotiza', 'Precios::cotiza_post');

    // Sucursales
    $routes->post('Sucursales/datos', 'Sucursales::datos_post');
    $routes->post('Sucursales/tipos', 'Sucursales::tipos_post');
    $routes->post('Sucursales/precios', 'Sucursales::precios_post');

    // Usuarios
    $routes->post('Usuarios/login', 'Usuarios::login_post');
    $routes->post('Usuarios/loginSocial', 'Usuarios::loginSocial_post');
    $routes->post('Usuarios/actualiza', 'Usuarios::actualiza_post');
    $routes->post('Usuarios/cuenta', 'Usuarios::cuenta_post');
    $routes->post('Usuarios/busco/(:segment)', 'Usuarios::busco_post/$1');
    $routes->post('Usuarios/socialLogin', 'Usuarios::socialLogin_post');
});
