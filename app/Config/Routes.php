<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Set the default controller and method - Public Homepage
$routes->get('/', 'PublicController::index');

// Public Routes
$routes->get('/about', 'PublicController::about');
$routes->match(['GET', 'POST'], '/contact', 'PublicController::contact');
$routes->get('/directory', 'PublicController::directory');
$routes->get('/switch-language/(:segment)', 'PublicController::switchLanguage/$1');

// Authentication Routes
$routes->match(['GET','POST'], '/login', 'AuthController::login');
$routes->get('/logout', 'AuthController::logout');

// Registration Routes
$routes->get('/register', 'RegisterController::create');
$routes->post('/register', 'RegisterController::store');

// Admin Routes
$routes->group('admin', ['filter' => 'adminAuth'], function($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');

    // User Management
    $routes->get('users', 'Admin\UsersController::index');
    $routes->post('users/approve/(:num)', 'Admin\UsersController::approve/$1');
    $routes->post('users/set-password/(:num)', 'Admin\UsersController::setPassword/$1');
    $routes->post('users/delete/(:num)', 'Admin\UsersController::delete/$1');
    $routes->post('users/bulk-delete', 'Admin\UsersController::bulkDelete');

    // Email Management
    $routes->get('email/compose', 'Admin\EmailController::compose');
    $routes->post('email/send', 'Admin\EmailController::send');
    $routes->get('email/logs', 'Admin\EmailController::logs');
    $routes->get('email/preview-recipients', 'Admin\EmailController::previewRecipients');

    // Notice Management
    $routes->resource('notices', ['controller' => 'Admin\NoticesController']);
});

// User Routes
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'User\DashboardController::index');
    $routes->get('contacts', 'User\ContactsController::index');
    $routes->get('contacts/view/(:num)', 'User\ContactsController::view/$1');
});

// Catch-all route for 404 errors
$routes->set404Override(function() {
    return view('errors/html/error_404');
});