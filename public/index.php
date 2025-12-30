<?php
/**
 * Application Entry Point
 * All requests come through here
 */

// Load the app
require_once __DIR__ . '/../app/init.php';

// Import Router
use App\Core\Router;

// Create router instance
$router = new Router();

// ========== DEFINE ROUTES ==========

// Landing Pages
$router->get('', 'HomeController', 'index');
$router->get('about', 'HomeController', 'about');
$router->get('contact', 'HomeController', 'contact');
$router->get('plans', 'HomeController', 'plans');

// Auth Routes
$router->get('login', 'AuthController', 'showLogin');
$router->post('login', 'AuthController', 'login');
$router->get('register', 'AuthController', 'showRegister');
$router->post('register', 'AuthController', 'register');
$router->get('logout', 'AuthController', 'logout');

// User Dashboard Routes
$router->get('account/dashboard', 'Account\DashboardController', 'index');
$router->get('account/deposit', 'Account\DepositController', 'index');
$router->post('account/deposit', 'Account\DepositController', 'create');
$router->get('account/withdraw', 'Account\WithdrawController', 'index');
$router->get('account/profile', 'Account\ProfileController', 'index');

// Admin Routes
$router->get('admin/dashboard', 'Admin\DashboardController', 'index');
$router->get('admin/users', 'Admin\UserController', 'index');

// Dispatch the router
$router->dispatch();