<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/admin/login', 'AdminAuthcontroller::login');
$routes->post('/admin/handle-login', 'adminAuthcontroller::handleLogin');
$routes->post('admin/logout', 'AdminAuthcontroller::logout');
$routes->get('admin/dashboard', 'AdminAuthcontroller::index'); 

$routes->get('departement/create', 'DepartementController::index', ['as' => 'DepartementIndex']);
$routes->post('departements/store', 'departementController::store', ['as' => 'DepartementStore']);
$routes->get('departements/delete/(:num)', 'DepartementController::delete/$1');

$routes->get('employes/create', 'EmployeController::create', ['as' => 'EmployeCreate']);
$routes->post('employes/store', 'EmployeController::store', ['as' => 'EmployeStore'] );

$routes->get('employes/liste', 'EmployeController::index', ['as' => 'EmployeIndex']);
$routes->get('employes/delete/(:num)', 'EmployeController::delete/$1');
$routes->post('employes/update/(:num)', 'EmployeController::update/$1');



