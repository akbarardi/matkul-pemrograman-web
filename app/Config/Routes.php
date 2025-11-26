<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/news', 'NewsController::index');
$routes->get('/news/(:any)', 'NewsController::viewNews/$1');

$routes->group('register', function($routes){
    $routes->get('/', 'RegisterController::index');
    $routes->post('/', 'RegisterController::store');
});


$routes->group('login', function ($routes) {
    $routes->get('/', 'LoginController::index');
    $routes->post('/', 'LoginController::login');
});

$routes->get('/dashboard', 'DashboardController::index');
$routes->get('/logout', 'LoginController::logout');

$routes->group('admin', ['filter' => 'auth'], function($routes){
    $routes->get('/', 'DashboardController::index');
	$routes->get('news', 'NewsAdminController::index');
	$routes->get('news/(:segment)/preview', 'NewsAdminController::preview/$1');
    $routes->add('news/new', 'NewsAdminController::create');
	$routes->add('news/(:segment)/edit', 'NewsAdminController::edit/$1');
	$routes->get('news/(:segment)/delete', 'NewsAdminController::delete/$1');

    $routes->group('documents', function($routes) {
        $routes->get('/', 'DocumentController::index');
        $routes->get('upload', 'DocumentController::upload');
        $routes->post('store', 'DocumentController::store');
        $routes->get('view/(:num)', 'DocumentController::view/$1');
        $routes->get('download/(:num)', 'DocumentController::download/$1');
        $routes->get('delete/(:num)', 'DocumentController::delete/$1');
    });
});

