<?php

use Controllers\ApiController;

$router->get('/api/users', [ApiController::class, 'getUsers']);
$router->post('/api/transactions/initiate', [ApiController::class, 'initiateTransfer']);
$router->get('/api/transactions', [ApiController::class, 'getTransactions']);
$router->post('/api/transactions/update-status', [ApiController::class, 'updateTransactionStatus']);
$router->get('/api/transactions/{id}/pdf', [ApiController::class, 'generatePdf']);
$router->get('/api/exchange-rates', [ApiController::class, 'getExchangeRates']);
$router->post('/api/exchange-rates', [ApiController::class, 'saveExchangeRates']);
$router->get('/api/exchange-rates/transaction-fees', [ApiController::class, 'getTransactionFees']);
$router->post('/api/exchange-rates/transaction-fees', [ApiController::class, 'saveTransactionFees']);
$router->get('/api/countries', [ApiController::class, 'getCountries']);
