<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/login', 'Auth::login');
$routes->post('/authenticate', 'Auth::authenticate');
$routes->get('/logout', 'Auth::logout');

// Public pages
$routes->get('courses', 'Courses::index');
$routes->get('admissions/apply', 'Admissions::index');
$routes->post('admissions/submit', 'Admissions::submit');

$routes->group('parent', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'Parent\Dashboard::index');
    $routes->get('children', 'Parent\Children::index');
    $routes->get('attendance', 'Parent\Attendance::index');
    $routes->get('timetable', 'Parent\Timetable::index');
    $routes->get('marks', 'Parent\Marks::index');
    $routes->get('fees', 'Parent\Fees::index');
    $routes->get('fees/invoice/(:num)', 'Parent\Fees::invoice/$1');
    $routes->get('payment/checkout/(:num)/(:num)', 'Parent\Payment::checkout/$1/$2');
    $routes->post('payment/pay/(:num)/(:num)', 'Parent\Payment::pay/$1/$2');
    $routes->get('notifications', 'Parent\Notifications::index');
    $routes->get('transport', 'Parent\Transport::index');
    $routes->get('transport/select/(:num)', 'Parent\Transport::select/$1');
    $routes->post('transport/save/(:num)', 'Parent\Transport::save/$1');
});

$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    // Students
    $routes->get('students', 'Admin\Students::index');
    $routes->match(['get','post'], 'students/create', 'Admin\Students::create');
    $routes->match(['get','post'], 'students/edit/(:num)', 'Admin\Students::edit/$1');
    $routes->get('students/delete/(:num)', 'Admin\Students::delete/$1');
    $routes->match(['get','post'], 'students/enrollments/(:num)', 'Admin\Students::enrollments/$1');
    $routes->get('students/lifecycle/(:num)', 'Admin\Students::lifecycle/$1');
    $routes->get('students/promote', 'Admin\Students::promoteList');
    $routes->get('students/promote/(:num)', 'Admin\Students::promoteDo/$1');
    $routes->get('students/graduate/(:num)', 'Admin\Students::graduate/$1');
    $routes->get('students/reactivate/(:num)', 'Admin\Students::reactivate/$1');
    $routes->match(['get','post'], 'students/auto-enroll', 'Admin\Students::autoEnrollClass');
    // Subjects
    $routes->get('classes', 'Admin\Classes::index');
    $routes->match(['get','post'], 'classes/create', 'Admin\Classes::create');
    $routes->match(['get','post'], 'classes/edit/(:num)', 'Admin\Classes::edit/$1');
    $routes->get('classes/delete/(:num)', 'Admin\Classes::delete/$1');
    // Fees
    $routes->get('fees', 'Admin\Fees::index');
    $routes->match(['get','post'], 'fees/create', 'Admin\Fees::create');
    $routes->match(['get','post'], 'fees/edit/(:num)', 'Admin\Fees::edit/$1');
    $routes->get('fees/delete/(:num)', 'Admin\Fees::delete/$1');
    // Payments
    $routes->get('payments', 'Admin\Payments::index');
    $routes->get('payments/delete/(:num)', 'Admin\Payments::delete/$1');
    // Staff
    $routes->get('staff', 'Admin\Staff::index');
    $routes->match(['get','post'], 'staff/create', 'Admin\Staff::create');
    $routes->match(['get','post'], 'staff/edit/(:num)', 'Admin\Staff::edit/$1');
    $routes->get('staff/delete/(:num)', 'Admin\Staff::delete/$1');
    // Parents
    $routes->get('parents', 'Admin\Parents::index');
    $routes->match(['get','post'], 'parents/create', 'Admin\Parents::create');
    $routes->match(['get','post'], 'parents/edit/(:num)', 'Admin\Parents::edit/$1');
    $routes->get('parents/delete/(:num)', 'Admin\Parents::delete/$1');
    // Library
    $routes->get('library/books', 'Admin\Library::books');
    $routes->match(['get','post'], 'library/books/create', 'Admin\Library::bookCreate');
    $routes->match(['get','post'], 'library/books/edit/(:num)', 'Admin\Library::bookEdit/$1');
    $routes->get('library/books/delete/(:num)', 'Admin\Library::bookDelete/$1');
    $routes->get('library/issues', 'Admin\Library::issues');
    $routes->match(['get','post'], 'library/issues/create', 'Admin\Library::issueCreate');
    $routes->match(['get','post'], 'library/issues/return/(:num)', 'Admin\Library::issueReturn/$1');
    $routes->get('library/issues/delete/(:num)', 'Admin\Library::issueDelete/$1');
    // Hostel
    $routes->get('hostel/rooms', 'Admin\Hostel::rooms');
    $routes->match(['get','post'], 'hostel/rooms/create', 'Admin\Hostel::roomCreate');
    $routes->match(['get','post'], 'hostel/rooms/edit/(:num)', 'Admin\Hostel::roomEdit/$1');
    $routes->get('hostel/rooms/delete/(:num)', 'Admin\Hostel::roomDelete/$1');
    $routes->get('hostel/allocations', 'Admin\Hostel::allocations');
    $routes->match(['get','post'], 'hostel/allocations/create', 'Admin\Hostel::allocationCreate');
    $routes->get('hostel/allocations/end/(:num)', 'Admin\Hostel::allocationEnd/$1');
    $routes->get('hostel/allocations/delete/(:num)', 'Admin\Hostel::allocationDelete/$1');
    // Transport
    $routes->get('transport/routes', 'Admin\Transport::routes');
    $routes->match(['get','post'], 'transport/routes/create', 'Admin\Transport::routeCreate');
    $routes->match(['get','post'], 'transport/routes/edit/(:num)', 'Admin\Transport::routeEdit/$1');
    $routes->get('transport/routes/delete/(:num)', 'Admin\Transport::routeDelete/$1');
    $routes->match(['get','post'], 'transport/stops/(:num)', 'Admin\Transport::stops/$1');
    $routes->get('transport/assignments', 'Admin\Transport::assignments');
    $routes->match(['get','post'], 'transport/assignments/create', 'Admin\Transport::assignmentCreate');
    $routes->get('transport/assignments/delete/(:num)', 'Admin\Transport::assignmentDelete/$1');
    // Admissions
    $routes->get('admissions', 'Admin\Admissions::index');
    $routes->get('admissions/view/(:num)', 'Admin\Admissions::view/$1');
    $routes->get('admissions/approve/(:num)', 'Admin\Admissions::approve/$1');
    $routes->get('admissions/reject/(:num)', 'Admin\Admissions::reject/$1');
    $routes->get('admissions/delete/(:num)', 'Admin\Admissions::delete/$1');
});
