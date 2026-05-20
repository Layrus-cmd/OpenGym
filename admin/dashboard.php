<?php

session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){

    header("Location: ../login.php");
}

include("../config/conexion.php");

/* CONTADORES */

$usuarios = mysqli_num_rows(
    mysqli_query($conexion, "SELECT * FROM usuarios")
);

$planes = mysqli_num_rows(
    mysqli_query($conexion, "SELECT * FROM planes")
);

$pagos = mysqli_num_rows(
    mysqli_query($conexion, "SELECT * FROM pagos")
);

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="d-flex">

    <!-- SIDEBAR -->

    <div
        class="bg-dark text-white p-4"
        style="width: 250px; height: 100vh;"
    >

        <h2 class="mb-4">
            OpenGym
        </h2>

        <ul class="nav flex-column">

            <li class="nav-item mb-3">

                <a href="#" class="nav-link text-white">
                    Dashboard
                </a>

            </li>

            <li class="nav-item mb-3">

                <a href="usuarios.php" class="nav-link text-white">
                    Usuarios
                </a>

            </li>
<!-- dashboard -->
            <li class="nav-item mb-3">

                <a href="planes.php" class="nav-link text-white">
                    Planes
                </a>

            </li>

            <li class="nav-item mb-3">

                <a href="pagos.php" class="nav-link text-white">
                    Pagos
                </a>

            </li>

            <li class="nav-item mb-3">

    <a href="anuncios.php" class="nav-link text-white">
        Anuncios
    </a>

</li>

            <li class="nav-item mb-3">

                <a href="../logout.php" class="nav-link text-danger">
                    Cerrar Sesion
                </a>

            </li>

        </ul>

    </div>

    <!-- CONTENIDO -->

    <div class="container-fluid p-4">

        <h1>
            Bienvenido <?php echo $_SESSION['nombre']; ?>
        </h1>

        <p>
            Panel administrativo de OpenGym
        </p>

        <!-- CARDS -->

        <div class="row mt-4">

            <div class="col-md-4">

                <div class="card bg-dark text-white p-4 shadow">

                    <h3>
                        Usuarios
                    </h3>

                    <h1>
                        <?php echo $usuarios; ?>
                    </h1>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card bg-dark text-white p-4 shadow">

                    <h3>
                        Planes
                    </h3>

                    <h1>
                        <?php echo $planes; ?>
                    </h1>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card bg-dark text-white p-4 shadow">

                    <h3>
                        Pagos
                    </h3>

                    <h1>
                        <?php echo $pagos; ?>
                    </h1>

                </div>

            </div>

        </div>

        <!-- TABLA -->

        <div class="card bg-dark text-white p-4 shadow mt-5">

            <h3 class="mb-4">
                Usuarios Registrados
            </h3>

            <table class="table table-dark table-hover">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $consulta = mysqli_query(
                        $conexion,
                        "SELECT * FROM usuarios"
                    );

                    while($fila = mysqli_fetch_assoc($consulta)){

                    ?>

                    <tr>

                        <td>
                            <?php echo $fila['id']; ?>
                        </td>

                        <td>
                            <?php echo $fila['nombre']; ?>
                        </td>

                        <td>
                            <?php echo $fila['email']; ?>
                        </td>

                        <td>
                            <?php echo $fila['rol']; ?>
                        </td>

                    </tr>

                    <?php
                    }
                    ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>