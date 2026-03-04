<?php
namespace Config;

$routes = Services::routes(true);

// Default route
$routes->get('/', 'App\Controllers\Home::index');

// Auth
$routes->get('auth/login', 'App\Controllers\Auth::login');
$routes->post('auth/attempt', 'App\Controllers\Auth::attempt');
$routes->get('auth/logout', 'App\Controllers\Auth::logout');

// Admin area (protected)

// Admin dashboard (requires login)
$routes->get('admin', 'App\Controllers\Admin::index', ['filter' => 'auth']);

// Users management (requires login + manage_users permission)
$routes->get('admin/users', 'App\Controllers\Admin::users', ['filter' => 'perm:manage_users']);
$routes->post('admin/saveUser', 'App\Controllers\Admin::saveUser', ['filter' => 'perm:manage_users']);
$routes->get('admin/export-users-excel', 'App\Controllers\Admin::exportUsersExcel', ['filter' => 'perm:manage_users']);
$routes->get('admin/export-users-pdf', 'App\Controllers\Admin::exportUsersPdf', ['filter' => 'perm:manage_users']);

// Roles management (requires login + manage_roles permission)
$routes->get('admin/roles', 'App\Controllers\Admin::roles', ['filter' => 'perm:manage_roles']);
$routes->post('admin/saveRole', 'App\Controllers\Admin::saveRole', ['filter' => 'perm:manage_roles']);
$routes->post('admin/editRole/(:num)', 'App\Controllers\Admin::editRole/$1', ['filter' => 'perm:manage_roles']);
$routes->post('admin/deleteRole/(:num)', 'App\Controllers\Admin::deleteRole/$1', ['filter' => 'perm:manage_roles']);
$routes->get('admin/export-roles-excel', 'App\Controllers\Admin::exportRolesExcel', ['filter' => 'perm:manage_roles']);
$routes->get('admin/export-roles-pdf', 'App\Controllers\Admin::exportRolesPdf', ['filter' => 'perm:manage_roles']);

// Role permissions UI
$routes->get('admin/role-permissions', 'App\Controllers\Admin::rolePermissions', ['filter' => 'auth']);
$routes->post('admin/saveRolePermissions', 'App\Controllers\Admin::saveRolePermissions', ['filter' => 'auth']);

// Audit logs (admin only)
$routes->get('admin/audit-logs', 'App\Controllers\AuditLog::logs', ['filter' => 'auth']);

return $routes;
