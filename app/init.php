<?php
$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'httponly' => true,
    'secure' => $isHttps,
    'samesite' => 'Lax',
]);
session_start();

$pdo = require __DIR__ . '/config/database.php';
require __DIR__ . '/helpers/validation.php';
require __DIR__ . '/helpers/csrf.php';
require __DIR__ . '/helpers/auth.php';
require __DIR__ . '/middleware/authMiddleware.php';
require __DIR__ . '/models/CateringModel.php';
require __DIR__ . '/models/User.php';
require __DIR__ . '/models/Client.php';
require __DIR__ . '/models/Menu.php';
require __DIR__ . '/models/Order.php';
require __DIR__ . '/controllers/AuthController.php';
require __DIR__ . '/controllers/ClientController.php';
require __DIR__ . '/controllers/MenuController.php';
require __DIR__ . '/controllers/OrderController.php';
