<?php
require_once 'conexion.php';

// Carpeta donde se guardan los pósters, dentro del propio proyecto
const CARPETA_IMAGENES = 'imagenes/';
const EXTENSIONES_VALIDAS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

$pdo = conectar();
$mensaje = '';
$tipoMensaje = 'success';

// Película que se está editando; si está vacía el formulario sirve para crear una nueva
$pelicula = ['id' => '', 'titulo' => '', 'imagen' => ''];

/**
 * Guarda el fichero subido en la carpeta imagenes y devuelve el nombre con el que se ha guardado.
 * Devuelve null si no se ha subido nada. Lanza una excepción si el fichero no es válido.
 */
function guardarImagen(array $fichero): ?string
{
    if ($fichero['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($fichero['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error al subir la imagen.');
    }

    $extension = strtolower(pathinfo($fichero['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, EXTENSIONES_VALIDAS) || getimagesize($fichero['tmp_name']) === false) {
        throw new Exception('El fichero debe ser una imagen jpg, png, gif o webp.');
    }

    if (!is_dir(CARPETA_IMAGENES)) {
        mkdir(CARPETA_IMAGENES, 0755, true);
    }

    // Nombre único para que dos pósters con el mismo nombre no se pisen
    $nombre = uniqid('poster_') . '.' . $extension;
    if (!move_uploaded_file($fichero['tmp_name'], CARPETA_IMAGENES . $nombre)) {
        throw new Exception('No se ha podido guardar la imagen en el servidor.');
    }
    return $nombre;
}

function borrarImagen(?string $nombre): void
{
    if ($nombre && is_file(CARPETA_IMAGENES . $nombre)) {
        unlink(CARPETA_IMAGENES . $nombre);
    }
}

function buscarPelicula(PDO $pdo, int $id): ?array
{
    $sentencia = $pdo->prepare('SELECT * FROM peliculas WHERE id = ?');
    $sentencia->execute([$id]);
    $fila = $sentencia->fetch();
    return $fila ?: null;
}

try {
    // INSERTAR o MODIFICAR: llega por POST desde el formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_POST['id'] ?? 0);
        $titulo = trim($_POST['titulo'] ?? '');

        if ($titulo === '') {
            throw new Exception('El título de la película es obligatorio.');
        }

        $nuevaImagen = guardarImagen($_FILES['imagen']);

        if ($id > 0) {
            $anterior = buscarPelicula($pdo, $id);
            if (!$anterior) {
                throw new Exception('La película que intentas modificar no existe.');
            }
            // Si no se sube imagen nueva se mantiene la que tenía
            $imagen = $nuevaImagen ?? $anterior['imagen'];
            $sentencia = $pdo->prepare('UPDATE peliculas SET titulo = ?, imagen = ? WHERE id = ?');
            $sentencia->execute([$titulo, $imagen, $id]);
            if ($nuevaImagen) {
                borrarImagen($anterior['imagen']);
            }
            header('Location: index.php?msg=modificada');
        } else {
            $sentencia = $pdo->prepare('INSERT INTO peliculas (titulo, imagen) VALUES (?, ?)');
            $sentencia->execute([$titulo, $nuevaImagen]);
            header('Location: index.php?msg=insertada');
        }
        exit;
    }

    // BORRAR: llega por GET desde el enlace de la papelera
    if (($_GET['accion'] ?? '') === 'borrar' && isset($_GET['id'])) {
        $anterior = buscarPelicula($pdo, (int) $_GET['id']);
        if ($anterior) {
            $sentencia = $pdo->prepare('DELETE FROM peliculas WHERE id = ?');
            $sentencia->execute([$anterior['id']]);
            borrarImagen($anterior['imagen']);
        }
        header('Location: index.php?msg=borrada');
        exit;
    }

    // EDITAR: carga la película en el formulario
    if (($_GET['accion'] ?? '') === 'editar' && isset($_GET['id'])) {
        $encontrada = buscarPelicula($pdo, (int) $_GET['id']);
        if ($encontrada) {
            $pelicula = $encontrada;
        } else {
            $mensaje = 'La película no existe.';
            $tipoMensaje = 'danger';
        }
    }
} catch (Exception $e) {
    $mensaje = $e->getMessage();
    $tipoMensaje = 'danger';
    // Se conserva lo que había escrito el usuario
    $pelicula['id'] = $_POST['id'] ?? '';
    $pelicula['titulo'] = $_POST['titulo'] ?? '';
}

// Mensajes que llegan después de redirigir
$mensajes = [
    'insertada' => 'Se ha insertado la película',
    'modificada' => 'Se ha modificado la película',
    'borrada' => 'Se ha borrado la película',
];
if ($mensaje === '' && isset($mensajes[$_GET['msg'] ?? ''])) {
    $mensaje = $mensajes[$_GET['msg']];
}

$peliculas = $pdo->query('SELECT * FROM peliculas ORDER BY id')->fetchAll();
$editando = $pelicula['id'] !== '';

function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Navbar</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Pricing</a></li>
                <li class="nav-item"><a class="nav-link disabled">Disabled</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container bg-body-tertiary py-3">
    <div class="row">

        <!-- Formulario: 4 columnas -->
        <div class="col-md-4">
            <h2><?= $editando ? 'Editar película' : 'Nueva película' ?></h2>

            <?php if ($mensaje !== ''): ?>
                <div class="alert alert-<?= $tipoMensaje ?>"><?= e($mensaje) ?></div>
            <?php endif; ?>

            <form action="index.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= e((string) $pelicula['id']) ?>">

                <div class="mb-3">
                    <label for="titulo" class="form-label">Título Película</label>
                    <input type="text" class="form-control" id="titulo" name="titulo"
                           value="<?= e($pelicula['titulo']) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="imagen" class="form-label">Imagen</label>
                    <?php if ($editando && $pelicula['imagen']): ?>
                        <div class="mb-2">
                            <img src="<?= CARPETA_IMAGENES . e($pelicula['imagen']) ?>" alt="Póster actual" height="100">
                        </div>
                    <?php endif; ?>
                    <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                </div>

                <button type="submit" class="btn btn-primary"><?= $editando ? 'Modificar' : 'Insertar' ?></button>
                <?php if ($editando): ?>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Tabla: 8 columnas -->
        <div class="col-md-8">
            <h2>Listado de películas</h2>
            <table class="table table-striped text-center align-middle">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>Imagen</th>
                    <th>Acción</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!$peliculas): ?>
                    <tr><td colspan="4">No hay películas guardadas</td></tr>
                <?php endif; ?>
                <?php foreach ($peliculas as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= e($p['titulo']) ?></td>
                        <td>
                            <?php if ($p['imagen']): ?>
                                <img src="<?= CARPETA_IMAGENES . e($p['imagen']) ?>" alt="<?= e($p['titulo']) ?>" height="140">
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="index.php?accion=editar&id=<?= $p['id'] ?>" class="btn btn-warning btn-sm" title="Editar">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <a href="index.php?accion=borrar&id=<?= $p['id'] ?>" class="btn btn-danger btn-sm ms-2" title="Borrar"
                               onclick="return confirm('¿Seguro que quieres borrar esta película?')">
                                <i class="bi bi-trash-fill"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
