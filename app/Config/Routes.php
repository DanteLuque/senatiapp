<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'SmsController::index');
$routes->post('/enviar_sms', 'SmsController::enviarSMS');
$routes->get('/reportes/r1', 'ReportController::getReport1');
