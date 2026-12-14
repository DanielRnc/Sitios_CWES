<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Database.php';

session_start();

$error = '';

// ===== 1. Si llega el formulario =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Todo lo que llega por POST es string: lo tratamos como tal
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $recordar = isset($_POST['recordar']); // bool: true si el check está marcado

    $pdo  = Database::getConexion();
    $stmt = $pdo->prepare('SELECT id, email, password FROM usuarios WHERE email = :email');
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['password'])) {

        // ===== 2. Cookie de recordar email =====
        if ($recordar) {
            // Guardar el email durante 30 días
            setcookie(COOKIE_EMAIL, $email, time() + COOKIE_DURACION, '/');
        } else {
            // Borrar la cookie: fecha en el pasado
            setcookie(COOKIE_EMAIL, '', time() - 3600, '/');
        }

        // ===== 3. Guardar datos en la sesión =====
        session_regenerate_id(true);
        $_SESSION['id_usuario'] = (int) $usuario['id'];
        $_SESSION['email']      = $usuario['email'];

        header('Location: index.php');
        exit;
    }

    $error = 'Email o contraseña incorrectos';
}

// ===== 4. Al mostrar el login, leer la cookie =====
$emailGuardado = (string) ($_COOKIE[COOKIE_EMAIL] ?? '');
$marcado       = $emailGuardado !== '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Iniciar sesión</h1>

    <?php if ($error !== ''): ?>
        <p style="color:red"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" action="login.php">
        <label>Email:
            <input type="email" name="email" value="<?= htmlspecialchars($emailGuardado) ?>" required>
        </label><br>

        <label>Contraseña:
            <input type="password" name="password" required>
        </label><br>

        <label>
            <input type="checkbox" name="recordar" <?= $marcado ? 'checked' : '' ?>>
            Recordar mi email
        </label><br>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>
