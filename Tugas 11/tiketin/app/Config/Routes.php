<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 * Konfigurasi Routing Resmi Aplikasi TIKETIN (Mengacu PRD Section 10.1 & 10.2)
 */

// 1. Public Portal
$routes->get('/', 'HomeController::index');
$routes->get('events', 'EventController::index');
$routes->get('events/(:segment)', 'EventController::show/$1');

// 2. Authentication & Password Recovery (FR-001 s.d. FR-004)
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::processLogin');
$routes->get('register', 'AuthController::register');
$routes->post('auth/register', 'AuthController::processRegister');
$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('auth/forgot-password', 'AuthController::processForgotPassword');
$routes->post('logout', 'AuthController::logout');
$routes->get('logout', 'AuthController::logout');

// 3. Customer Portal (Protected by AuthFilter)
$routes->group('customer', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'BookingController::customerDashboard');
    $routes->get('bookings', 'BookingController::index');
    $routes->post('bookings', 'BookingController::store');
    $routes->get('bookings/(:segment)', 'BookingController::show/$1');
    $routes->post('bookings/(:segment)/cancel', 'BookingController::cancel/$1');
    $routes->post('payments', 'PaymentController::pay');
    $routes->get('tickets', 'ETicketController::index');
    $routes->get('tickets/(:segment)/view', 'ETicketController::viewTicket/$1');
    $routes->get('tickets/(:segment)/pdf', 'ETicketController::downloadPdf/$1');
    $routes->get('profile', 'BookingController::profile');
    $routes->post('profile', 'BookingController::updateProfile');
});

// 4. Super Admin Portal (Protected by RoleFilter: admin)
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::admin');

    // Users Management (FR-005 & FR-007)
    $routes->get('users', 'DashboardController::users');
    $routes->post('users', 'DashboardController::storeUser');
    $routes->post('users/(:num)/toggle', 'DashboardController::toggleUserStatus/$1');

    // Event Categories
    $routes->get('categories', 'EventController::categories');
    $routes->post('categories', 'EventController::storeCategory');
    $routes->post('categories/(:num)/delete', 'EventController::deleteCategory/$1');

    // Events CRUD (FR-008 s.d. FR-015)
    $routes->get('events', 'EventController::adminIndex');
    $routes->get('events/create', 'EventController::create');
    $routes->post('events', 'EventController::store');
    $routes->get('events/(:num)/edit', 'EventController::edit/$1');
    $routes->post('events/(:num)/update', 'EventController::update/$1');
    $routes->post('events/(:num)/delete', 'EventController::delete/$1');

    // Ticket Categories & Quota (FR-018 s.d. FR-025)
    $routes->get('ticket-categories', 'TicketController::index');
    $routes->post('ticket-categories', 'TicketController::store');
    $routes->post('ticket-categories/(:num)/toggle', 'TicketController::toggleStatus/$1');
    $routes->post('ticket-categories/(:num)/delete', 'TicketController::delete/$1');

    // Bookings, Payments, E-Tickets
    $routes->get('bookings', 'BookingController::adminIndex');
    $routes->get('payments', 'PaymentController::index');
    $routes->post('payments/verify/(:segment)', 'PaymentController::verify/$1');
    $routes->get('e-tickets', 'ETicketController::adminIndex');

    // QR Validation & Check-In
    $routes->get('check-in', 'ValidationController::index');
    $routes->post('check-in/scan', 'ValidationController::scan');

    // Reports & Export PDF / Excel (FR-061 s.d. FR-068)
    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/pdf', 'ReportController::exportPdf');
    $routes->get('reports/excel', 'ReportController::exportExcel');

    // Settings & Activity Audit Log
    $routes->get('settings', 'DashboardController::settings');
});

// 5. Event Organizer Portal (Protected by RoleFilter: organizer,admin)
$routes->group('organizer', ['filter' => 'role:organizer,admin'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::organizer');
    $routes->get('events', 'EventController::adminIndex');
    $routes->get('events/create', 'EventController::create');
    $routes->post('events', 'EventController::store');
    $routes->get('events/(:num)/edit', 'EventController::edit/$1');
    $routes->post('events/(:num)/update', 'EventController::update/$1');
    $routes->get('ticket-categories', 'TicketController::index');
    $routes->post('ticket-categories', 'TicketController::store');
    $routes->get('bookings', 'BookingController::adminIndex');
    $routes->get('payments', 'PaymentController::index');
    $routes->post('payments/verify/(:segment)', 'PaymentController::verify/$1');
    $routes->get('check-in', 'ValidationController::index');
    $routes->post('check-in/scan', 'ValidationController::scan');
    $routes->get('reports', 'ReportController::index');
    $routes->get('reports/pdf', 'ReportController::exportPdf');
    $routes->get('reports/excel', 'ReportController::exportExcel');
});

// 6. Ticket Officer Portal (Protected by RoleFilter: officer,organizer,admin)
$routes->group('officer', ['filter' => 'role:officer,organizer,admin'], static function ($routes) {
    $routes->get('scanner', 'ValidationController::index');
    $routes->post('scan', 'ValidationController::scan');
});

// 7. Payment Gateway Webhook (Signature-verified, stateless - PRD 10.2 & 11.5)
$routes->post('webhooks/payment', 'PaymentController::webhook');
