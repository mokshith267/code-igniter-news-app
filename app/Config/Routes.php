<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'News::index');
$routes->get('news', 'News::index');
$routes->get('news/new', 'News::new');
$routes->get('news/create', 'News::new');
$routes->post('news', 'News::create');
$routes->get('news/(:segment)/edit', 'News::edit/$1');
$routes->post('news/(:segment)/update', 'News::update/$1');
$routes->post('news/(:segment)/delete', 'News::delete/$1');
$routes->get('news/(:segment)', 'News::show/$1');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('logout', 'Auth::logout');
