<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// =======================
// DEFAULT ROUTE
// =======================
$routes->get('/', 'Home::index');


// =======================
// TEST ROUTE (YOU USED FOR DEBUGGING)
// =======================
$routes->get('test', 'Test::index');


// =======================
// SURVEY ROUTES (PUBLIC USERS)
// =======================

// View survey by slug
$routes->get('survey/(:segment)', 'Survey::view/$1');

// Submit survey responses
$routes->post('survey/submit/(:num)', 'Survey::submit/$1');

// =======================
// ADMIN ROUTES
// =======================

// Admin dashboard
$routes->get('admin', 'Admin::dashboard');

// Upload CSV form
$routes->get('admin/upload', 'Admin::upload');

// Process CSV upload
$routes->post('admin/upload', 'Admin::processUpload');


// =======================
// ADMIN EXTRA FEATURES (NEXT PHASE)
// =======================

// List all surveys
$routes->get('admin/surveys', 'Admin::surveys');

// Enable / Disable survey
$routes->get('admin/toggle/(:num)', 'Admin::toggle/$1');

// View responses
$routes->get('admin/responses/(:num)', 'Admin::responses/$1');

// Download responses CSV
$routes->get('admin/download/(:num)', 'Admin::download/$1');