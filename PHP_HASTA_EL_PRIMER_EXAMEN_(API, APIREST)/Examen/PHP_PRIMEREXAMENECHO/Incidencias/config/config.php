<?php
declare(strict_types=1);
/**
 * Configuracion de la base de datos
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'incidencias_tic');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

const COOKIE_EMAIL      = 'ultimo_email';    // nombre de la cookie
const COOKIE_DURACION   = 60 * 60 * 24 * 30; // 30 días en segundos