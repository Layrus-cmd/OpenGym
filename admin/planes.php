<?php
// planes
session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){

    header("Location: ../login.php");
}

include("../config/conexion.php");

// funcion agregar plan

if(isset($_POST['agregar'])){

    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $duracion = $_POST['duracion'];
    $beneficios = $_POST['beneficios'];

    mysqli_query(

        $conexion,

        "INSERT INTO planes
        (nombre_plan, precio, duracion, beneficios)

        VALUES

        ('$nombre','$precio','$duracion','$beneficios')"
    );
}

/* ELIMINAR */

if(isset($_GET['eliminar'])){

    $id = $_GET['eliminar'];

    mysqli_query(
        $conexion,
        "DELETE FROM planes WHERE id='$id'"
    );

    header("Location: planes.php");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Planes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">

        <h1>
            Gestion de Planes
        </h1>

        <a href="dashboard.php" class="btn btn-danger">
            Volver
        </a>

    </div>

    <!-- FORMULARIO -->

    <div class="card bg-dark text-white p-4 shadow mb-5">

        <h3 class="mb-4">
            Agregar Plan
        </h3>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Nombre del Plan
                </label>

                <input
                    type="text"
                    name="nombre"
                    class="form-control bg-dark text-white"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Precio
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="precio"
                    class="form-control bg-dark text-white"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Duracion
                </label>

                <input
                    type="text"
                    name="duracion"
                    class="form-control bg-dark text-white"
                    required
                >

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Beneficios
                </label>

                <textarea
                    name="beneficios"
                    class="form-control bg-dark text-white"
                    rows="4"
                ></textarea>

            </div>

            <button
                type="submit"
                name="agregar"
                class="btn btn-danger"
            >
                Agregar Plan
            </button>

        </form>

    </div>

    <!-- TABLA -->

    <div class="card bg-dark text-white p-4 shadow">

        <h3 class="mb-4">
            Planes Registrados
        </h3>

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Plan</th>
                    <th>Precio</th>
                    <th>Duracion</th>
                    <th>Beneficios</th>
                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $consulta = mysqli_query(
                    $conexion,
                    "SELECT * FROM planes"
                );

                while($fila = mysqli_fetch_assoc($consulta)){

                ?>

                <tr>

                    <td>
                        <?php echo $fila['id']; ?>
                    </td>

                    <td>
                        <?php echo $fila['nombre_plan']; ?>
                    </td>

                    <td>
                        $<?php echo $fila['precio']; ?>
                    </td>

                    <td>
                        <?php echo $fila['duracion']; ?>
                    </td>

                    <td>
                        <?php echo $fila['beneficios']; ?>
                    </td>

                    <td>

                        <a
                            href="planes.php?eliminar=<?php echo $fila['id']; ?>"
                            class="btn btn-danger btn-sm"
                        >
                            Eliminar
                        </a>

                    </td>

                </tr>

                <?php
                }
                ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>