<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cine</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Navbar</a>
    </div>
</nav>

<div class="container mt-3">
    <div class="row">

        <div class="col-4">
            <h2>Nueva película</h2>
            <div class="alert alert-success">Se ha insertado la película</div>
            <form action="index.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Título Película</label>
                    <input type="text" class="form-control" name="titulo">
                </div>
                <div class="mb-3">
                    <label class="form-label">Imagen</label>
                    <input type="file" class="form-control" name="imagen">
                </div>
                <button type="submit" class="btn btn-primary">Insertar</button>
            </form>
        </div>

        <div class="col-8">
            <h2>Listado de películas</h2>
            <table class="table table-striped text-center align-middle">
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>Imagen</th>
                    <th>Acción</th>
                </tr>
                <tr>
                    <td>0</td>
                    <td>Peli 1</td>
                    <td><img src="imagenes/increibles2.jpg" height="140"></td>
                    <td>
                        <a href="#" class="btn btn-warning btn-sm"><i class="bi bi-pencil-fill"></i></a>
                        <a href="#" class="btn btn-danger btn-sm"><i class="bi bi-trash-fill"></i></a>
                    </td>
                </tr>
                <tr>
                    <td>1</td>
                    <td>Peli 2</td>
                    <td><img src="imagenes/mammamia.jpg" height="140"></td>
                    <td>
                        <a href="#" class="btn btn-warning btn-sm"><i class="bi bi-pencil-fill"></i></a>
                        <a href="#" class="btn btn-danger btn-sm"><i class="bi bi-trash-fill"></i></a>
                    </td>
                </tr>
            </table>
        </div>

    </div>
</div>

</body>
</html>