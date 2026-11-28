<?php

use App\Controllers\Pages;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', static fn () => redirect()->to(site_url('login')));

$routes->match(['GET', 'POST'], 'login', 'Auth::login');
$routes->post('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->post('dashboard/attendance', 'Dashboard::attendance');
    $routes->post('dashboard/break', 'Dashboard::startBreak');
    $routes->post('dashboard/work', 'Dashboard::endBreak');
    $routes->post('dashboard/leave', 'Dashboard::leave');

    $routes->match(['GET', 'POST'], 'time-management/performance', 'Performance::index');
    $routes->get('time-management/performance/print', 'Performance::print');
    $routes->post('time-management/performance/logbreak', 'Performance::breakLog');

    $routes->get('time-management/leave', 'Leave::index');
    $routes->post('time-management/leave/submit', 'Leave::submit');

    foreach (array_keys(Pages::PAGES) as $uri) {
        $routes->get($uri, 'Pages::show');
    }
});

$routes->set404Override('App\Controllers\Pages::notFound');
