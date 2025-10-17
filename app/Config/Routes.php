<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Ruta principal - redirige al login
$routes->get('/', 'Auth::login');

// Rutas de autenticación
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/authenticate', 'Auth::authenticate');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/process-register', 'Auth::processRegister');
//$routes->get('auth/forgot-password', 'Auth::forgotPassword');
$routes->match(['get', 'post'], 'auth/forgotPassword', 'Auth::forgotPassword');
$routes->post('auth/process-forgot-password', 'Auth::processForgotPassword');
$routes->get('auth/change-language/(:alpha)', 'Auth::changeLanguage/$1');

// Rutas de Perfil
$routes->group('profile', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Profile::index');
    $routes->get('edit', 'Profile::edit');
    $routes->post('update', 'Profile::update');
    $routes->get('change-password', 'Profile::changePassword');
    $routes->post('update-password', 'Profile::updatePassword');
    $routes->post('change-image', 'Profile::changeProfileImage');
    $routes->get('delete-image', 'Profile::deleteProfileImage');
});

// Rutas de Gestión de Usuarios
$routes->group('users', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Users::index');
    $routes->get('show/(:num)', 'Users::show/$1');
    $routes->get('create', 'Users::create');
    $routes->post('store', 'Users::store');
    $routes->get('edit/(:num)', 'Users::edit/$1');
    $routes->post('update/(:num)', 'Users::update/$1');
    $routes->get('delete/(:num)', 'Users::delete/$1');
});

// Rutas para Maestro (protegidas)
$routes->group('maestro', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Maestro\Dashboard::index');
    
    // Gestión de tareas
    $routes->get('tareas', 'Maestro\Tareas::index');
    $routes->get('tareas/crear', 'Maestro\Tareas::crear');
    $routes->post('tareas/guardar', 'Maestro\Tareas::guardar');
    $routes->get('tareas/editar/(:num)', 'Maestro\Tareas::editar/$1');
    $routes->post('tareas/actualizar/(:num)', 'Maestro\Tareas::actualizar/$1');
    $routes->get('tareas/eliminar/(:num)', 'Maestro\Tareas::eliminar/$1');
    $routes->get('tareas/ver/(:num)', 'Maestro\Tareas::ver/$1');
    
    // Reportes
    $routes->get('reportes', 'Maestro\Reportes::index');
    $routes->get('reportes/estudiante/(:num)', 'Maestro\Reportes::estudiante/$1');
});

// Rutas para Estudiante (protegidas)
$routes->group('estudiante', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Estudiante\Dashboard::index');
    $routes->get('mis-tareas', 'Estudiante\MisTareas::index');
    $routes->get('tarea/ver/(:num)', 'Estudiante\MisTareas::ver/$1');
    $routes->post('tarea/marcar-completada/(:num)', 'Estudiante\MisTareas::marcarCompletada/$1');
});
