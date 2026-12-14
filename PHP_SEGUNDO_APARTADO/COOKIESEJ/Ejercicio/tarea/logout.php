<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

session_start();

// 1. Vaciar $_SESSION
$_SESSION = [];

// 2. Borrar la cookie del email
setcookie(COOKIE_EMAIL, '', time() - 3600, '/');

// 3. Destruir la sesión
session_destroy();

// 4. Redirigir al login
header('Location: login.php');
exit;
