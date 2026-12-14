<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

class Database
{
    // Aquí se guarda la única conexión. Empieza vacía.
    private static ?PDO $conexion = null;

    // Constructor privado: nadie puede hacer new Database()
    private function __construct() {}

    public static function getConexion(): PDO
    {
        // Solo se crea la conexión la primera vez
        if (self::$conexion === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            self::$conexion = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }

        // Las siguientes veces devuelve la misma
        return self::$conexion;
    }
}
