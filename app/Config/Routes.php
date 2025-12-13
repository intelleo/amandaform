<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/template', 'Template::index');

// Routes untuk SPA Pages (serve main template)
// Ketika user refresh atau akses langsung, serve template utama
// SPA router akan handle loading konten yang sesuai
$routes->get('/dashboard', 'Template::index');
$routes->get('/form', 'Template::index');
$routes->get('/riwayat', 'Template::index');
$routes->get('/profile', 'Template::index');

// API Routes untuk SPA (load konten via AJAX)
// Setiap halaman punya controller sendiri untuk better separation of concerns
$routes->get('/api/pages/dashboard', 'Dashboard::index');
$routes->get('/api/pages/form', 'FormList::index');
$routes->get('/api/pages/riwayat', 'History::index');
$routes->get('/api/pages/profile', 'Profile::index');
$routes->get('/api/templates/(:num)', 'FormList::getTemplate/$1');
$routes->post('/form/print-preview', 'FormList::printPreview');
