<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
// The Auto Routing (Legacy) is very dangerous. It is easy to create vulnerable apps
// where controller filters or CSRF protection are bypassed.
// If you don't want to define all routes, please use the Auto Routing (Improved).
// Set `$autoRoutesImproved` to true in `app/Config/Feature.php` and set the following to true.
//$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index',['filter' => 'authGuard']);
$routes->post('/login', 'LoginController::loginAuth');
$routes->get('/login', 'LoginController::index');
$routes->get('/logout', 'LoginController::logout');
$routes->post('/', 'Home::save', ['filter' => 'authGuard']);
$routes->get('/poliza/(:num)', 'Home::poliza/$1', ['filter' => 'authGuard']);
$routes->get('/pdf1/(:num)', 'Home::pdf1/$1', ['filter' => 'authGuard']);
$routes->get('/pdf2/(:num)', 'Home::pdf2/$1', ['filter' => 'authGuard']);
$routes->get('/pdf3/(:num)', 'Home::pdf3/$1', ['filter' => 'authGuard']);
$routes->get('/pdf4/(:num)', 'Home::pdf4/$1', ['filter' => 'authGuard']);
$routes->post('/documentos/email', 'Home::sendDocumentEmail', ['filter' => 'authGuard']);
$routes->get('/polizas/buscar', 'Home::searchPolizas', ['filter' => 'authGuard']);
$routes->get('/verify/(:any)', 'Home::verify/$1');
$routes->get('/polizas/(:num)', 'Home::polizas/$1', ['filter' => 'authGuard']);
/*
 * -------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}

$routes->post('facturacion/procesar/(:num)', 'FacturacionController::procesar/$1', ['filter' => 'authGuard']);
$routes->get('facturacion/descargar/(:num)', 'FacturacionController::descargar/$1', ['filter' => 'authGuard']);

