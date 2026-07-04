<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');


// <-----Pages Routes----->
$routes->get('/', 'frontend\HomeController::index');
$routes->get('home', 'frontend\HomeController::index');

$routes->get('about', 'frontend\AboutController::index');

$routes->get('course', 'frontend\CourseController::index');

$routes->get('event', 'frontend\EventController::index');

$routes->get('pricing', 'frontend\PricingController::index');

$routes->get('login', 'frontend\LoginController::index');

$routes->get('contact', 'frontend\ContactController::index');

$routes->get('trainer', 'frontend\TrainerController::index');


// <-----End Pages Routes----->

// <-----Authentication Routes Are Started From Here----->

$routes->get('login', 'frontend\LoginController::index');
$routes->post('login/auth', 'frontend\LoginController::authenticate');
