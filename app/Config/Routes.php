<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'CityController::index');
$routes->get('/cities', 'CityController::index');
$routes->post('/cities/fetch', 'CityController::fetchAll');
$routes->get('/cities/edit/(:num)', 'CityController::edit/$1');
$routes->post('/cities/store', 'CityController::store');
$routes->get('/cities/delete/(:num)', 'CityController::delete/$1');
$routes->get('/states/by-country/(:num)', 'CityController::getStatesByCountry/$1');
$routes->get('/import', 'ImportController::index');
$routes->post('/import/upload', 'ImportController::upload');
$routes->get('/import/sample', 'ImportController::downloadSample');