<?php

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\MaintenanceTypeController;
use App\Controllers\ProfileController;
use App\Controllers\ReportController;
use App\Controllers\ServiceController;
use App\Controllers\VehicleController;

/** @var \App\Core\Router $router */

$router->get('/', [AuthController::class, 'home']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/profile', [ProfileController::class, 'show']);
$router->post('/profile', [ProfileController::class, 'update']);
$router->post('/profile/password', [ProfileController::class, 'updatePassword']);

$router->get('/vehicles', [VehicleController::class, 'index']);
$router->get('/vehicles/create', [VehicleController::class, 'create']);
$router->post('/vehicles', [VehicleController::class, 'store']);
$router->get('/vehicles/{id}', [VehicleController::class, 'show']);
$router->get('/vehicles/{id}/edit', [VehicleController::class, 'edit']);
$router->post('/vehicles/{id}/update', [VehicleController::class, 'update']);
$router->post('/vehicles/{id}/archive', [VehicleController::class, 'archive']);
$router->get('/vehicles/{id}/odometer', [VehicleController::class, 'odometer']);
$router->post('/vehicles/{id}/odometer', [VehicleController::class, 'updateOdometer']);
$router->get('/vehicles/{id}/settings', [VehicleController::class, 'settings']);
$router->post('/vehicles/{id}/settings', [VehicleController::class, 'saveSettings']);

$router->get('/vehicles/{vid}/services', [ServiceController::class, 'index']);
$router->get('/vehicles/{vid}/services/create', [ServiceController::class, 'create']);
$router->post('/vehicles/{vid}/services', [ServiceController::class, 'store']);
$router->post('/vehicles/{vid}/services/{id}/archive', [ServiceController::class, 'archive']);

$router->get('/maintenance-types', [MaintenanceTypeController::class, 'index']);
$router->get('/maintenance-types/create', [MaintenanceTypeController::class, 'create']);
$router->post('/maintenance-types', [MaintenanceTypeController::class, 'store']);
$router->get('/maintenance-types/{id}/edit', [MaintenanceTypeController::class, 'edit']);
$router->post('/maintenance-types/{id}/update', [MaintenanceTypeController::class, 'update']);
$router->post('/maintenance-types/{id}/toggle', [MaintenanceTypeController::class, 'toggle']);

$router->get('/reports', [ReportController::class, 'index']);
$router->get('/reports/vehicles/{vid}', [ReportController::class, 'vehicle']);
