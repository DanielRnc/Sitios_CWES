<?php
declare(strict_types=1);

// ===== Conexión a la base de datos =====
const DB_HOST = 'localhost';
const DB_NAME = 'incidencias';
const DB_USER = 'root';
const DB_PASS = '';
const DB_CHARSET = 'utf8mb4';

// ===== Cookies =====
const COOKIE_EMAIL = 'recordar_email';     // nombre de la cookie
const COOKIE_DURACION = 60 * 60 * 24 * 30; // 30 días en segundos
