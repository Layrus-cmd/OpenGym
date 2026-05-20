<?php
// APARTADO DE ANUNCIOS
session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){

    header("Location: ../login.php");
}

include("../config/conexion.php");

/* PUBLICAR */

if(isset($_POST['publicar'])){

    $empleado = $_SESSION['id'];

    $titulo = $_POST['titulo'];
    $contenido = $_POST['contenido'];
    $fecha = date("Y-m-d");

    mysqli_query(

        $conexion,

        "INSERT INTO anuncios
        (empleado_id, titulo, contenido, fecha)

        VALUES

        ('$empleado','$titulo','$contenido','$fecha')"
    );
}

// funcion eliminar

if(isset($_GET['eliminar'])){

    $id = $_GET['eliminar'];

    mysqli_query(
        $conexion,
        "DELETE FROM anuncios WHERE id='$id'"
    );

    header("Location: anuncios.php");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Anuncios</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">

        <h1>
            Gestion de Anuncios
        </h1>

        <a href="dashboard.php" class="btn btn-danger">
            Volver
        </a>

    </div>

    <!-- FORM -->

    <div class="card bg-dark text-white p-4 shadow mb-5">

        <h3 class="mb-4">
            Publicar Anuncio
        </h3>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Titulo
                </label>

                <input
                    type="text"
                    name="titulo"
                    class="form-control bg-dark text-white"
                    required
                >

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Contenido
                </label>

                <textarea
                    name="contenido"
                    rows="5"
                    class="form-control bg-dark text-white"
                    required
                ></textarea>

            </div>

            <button
                type="submit"
                name="publicar"
                class="btn btn-danger"
            >
                Publicar
            </button>

        </form>

    </div>

    <!-- LISTA -->

    <div class="card bg-dark text-white p-4 shadow">

        <h3 class="mb-4">
            Anuncios Publicados
        </h3>

        <?php

        $consulta = mysqli_query(

            $conexion,

            "SELECT anuncios.*, usuarios.nombre

            FROM anuncios

            INNER JOIN usuarios
            ON anuncios.empleado_id = usuarios.id

            ORDER BY anuncios.id DESC"
        );

        while($a = mysqli_fetch_assoc($consulta)){

        ?>

        <div class="border-bottom pb-4 mb-4">

            <h4>
                <?php echo $a['titulo']; ?>
            </h4>

            <p class="mt-3">

                <?php echo $a['contenido']; ?>

            </p>

            <small class="text-secondary">

                Publicado por:
                <?php echo $a['nombre']; ?>

                |

                <?php echo $a['fecha']; ?>

            </small>

            <br><br>

            <a
                href="anuncios.php?eliminar=<?php echo $a['id']; ?>"
                class="btn btn-danger btn-sm"
            >
                Eliminar
            </a>

        </div>

        <?php
        }
        ?>

    </div>

</div>

</body>
</html>