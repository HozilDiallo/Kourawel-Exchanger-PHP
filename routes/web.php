<?php

use Controllers\AuthController;
use Controllers\UserController;
use Controllers\AdminController;

$router->get('/', [AuthController::class, 'home']);
$router->get('/about', [AuthController::class, 'about']);
$router->get('/terms-cond', [AuthController::class, 'terms']);

$router->get('/auth/login', [AuthController::class, 'loginForm']);
$router->post('/auth/login', [AuthController::class, 'login']);
$router->get('/auth/register', [AuthController::class, 'registerForm']);
$router->post('/auth/register', [AuthController::class, 'register']);
$router->get('/auth/logout', [AuthController::class, 'logout']);
$router->get('/auth/forgot-password', [AuthController::class, 'forgotPasswordForm']);
$router->post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
$router->get('/auth/reset-password', [AuthController::class, 'resetPasswordForm']);
$router->post('/auth/reset-password', [AuthController::class, 'resetPassword']);
$router->get('/verify', [AuthController::class, 'verifyOtpForm']);
$router->post('/verify', [AuthController::class, 'verifyOtp']);
$router->post('/verify/resend', [AuthController::class, 'resendOtp']);

$router->get('/user/dashboard', [UserController::class, 'dashboard']);
$router->get('/user/transaction', [UserController::class, 'transactionForm']);
$router->post('/user/transaction', [UserController::class, 'initiateTransaction']);
$router->get('/user/history', [UserController::class, 'history']);
$router->get('/user/profile', [UserController::class, 'profileForm']);
$router->post('/user/profile', [UserController::class, 'updateProfile']);
$router->get('/user/transaction/{id}/pdf', [UserController::class, 'downloadPdf']);

$router->get('/admin/dashboard', [AdminController::class, 'dashboard']);
$router->get('/admin/transactions', [AdminController::class, 'transactions']);
$router->post('/admin/transactions/update-status', [AdminController::class, 'updateTransactionStatus']);
$router->get('/admin/others', [AdminController::class, 'others']);
$router->get('/admin/settings', [AdminController::class, 'settings']);
$router->post('/admin/settings/exchange-rates', [AdminController::class, 'saveExchangeRates']);
$router->post('/admin/settings/transaction-fees', [AdminController::class, 'saveTransactionFees']);
$router->delete('/admin/settings/transaction-fees/{id}', [AdminController::class, 'deleteTransactionFee']);
