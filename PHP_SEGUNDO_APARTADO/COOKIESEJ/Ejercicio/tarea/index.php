<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Database.php';

session_start();

// Si no hay sesión, al login
if (!isset($_SESSION['id_usuario'])) {
    header('Location: login.php');
    exit;
}

// Ejemplo de strict_types con datos de GET: convertir SIEMPRE
$id = (int) ($_GET['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Incidencias</title>
</head>
<body>
    <p>Hola, <?= htmlspecialchars($_SESSION['email']) ?> | <a href="logout.php">Cerrar sesión</a></p>
    <h1>Gestión de incidencias</h1>
    <!-- Aquí va el listado de incidencias de tu proyecto -->
</body>
</html>
