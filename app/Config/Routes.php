<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index');

// Auth Routes
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::processRegister');
$routes->get('logout', 'AuthController::logout');

// Public Event Detail
$routes->get('event/(:segment)', 'BookingController::detail/$1');

// Customer Routes (Harus Login)
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->post('booking/checkout', 'BookingController::checkout');
    $routes->get('booking/payment/(:segment)', 'BookingController::payment/$1');
    $routes->post('booking/confirm-payment', 'BookingController::confirmPayment');
    $routes->post('booking/cancel', 'BookingController::cancelBooking');
    $routes->get('my-tickets', 'BookingController::myTickets');
});

// Ticket Officer & Check-in Routes (ticket_officer, event_organizer, super_admin)
$routes->group('officer', ['filter' => 'auth'], function ($routes) {
    $routes->get('checkin', 'CheckinController::index');
    $routes->post('checkin/validate', 'CheckinController::validateTicket');
});

// Admin & Organizer Routes (super_admin & event_organizer)
$routes->group('admin', ['filter' => 'admin'], function ($routes) {
    $routes->get('dashboard', 'Admin\EventController::index');
    $routes->get('events/create', 'Admin\EventController::create');
    $routes->post('events/store', 'Admin\EventController::store');
    $routes->get('events/edit/(:num)', 'Admin\EventController::edit/$1');
    $routes->post('events/update/(:num)', 'Admin\EventController::update/$1');
    $routes->get('events/delete/(:num)', 'Admin\EventController::delete/$1');
    
    // Kelola Kategori Tiket per Event
    $routes->get('events/(:num)/tickets', 'Admin\EventController::tickets/$1');
    $routes->post('events/(:num)/tickets/store', 'Admin\EventController::storeTicket/$1');
    $routes->get('tickets/delete/(:num)', 'Admin\EventController::deleteTicket/$1');

    // Data Transaksi & Booking
    $routes->get('bookings', 'Admin\EventController::bookings');

    $routes->get('analytics', 'Admin\ReportController::index');
    $routes->get('reports/pdf', 'Admin\ReportController::exportPdf');
});