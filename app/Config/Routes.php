<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
// Rotas de Autenticação
$routes->get('login', 'AuthController::login');
$routes->post('auth/check', 'AuthController::authenticate');
$routes->get('register', 'AuthController::register');
$routes->post('auth/store', 'AuthController::store');

// Grupo protegido pelo Filtro 'auth'
$routes->group('', ['filter' => 'auth'], function($routes) {
        $routes->get('feed', 'FeedController::index');
        $routes->get('perfil', 'ProfileController::index');
    $routes->get('logout', 'AuthController::logout');
});