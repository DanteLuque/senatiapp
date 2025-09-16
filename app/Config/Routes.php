<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'SmsController::index');
$routes->get('/prueba', 'SmsController::prueba');
$routes->post('/enviar_sms', 'SmsController::enviarSMS');
