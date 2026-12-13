<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/user.php';
require_once __DIR__ . '/controllers/authController.php';

$database = new Database();
$userModel = new User($database);
$authController = new AuthController($userModel);

$authController->logout();