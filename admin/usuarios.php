<?php
// APARTADO DE USUARIOS
session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){

    header("Location: ../login.php");
}

include("../config/conexion.php");

/* ELIMINAR */

if(isset($_GET['eliminar'])){

    $id = $_GET['eliminar'];

    mysqli_query(
        $conexion,
        "DELETE FROM usuarios WHERE id = '$id'"
    );

    header("Location: usuarios.php");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Usuarios</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">

        <h1>
            Gestion de Usuarios
        </h1>

        <a href="dashboard.php" class="btn btn-danger">
            Volver
        </a>

    </div>

    <div class="card bg-dark text-white p-4 shadow">

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Acciones</th>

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
                        <?php echo $fila['apellido']; ?>
                    </td>

                    <td>
                        <?php echo $fila['email']; ?>
                    </td>

                    <td>
                        <?php echo $fila['rol']; ?>
                    </td>

                    <td>

                        <a
                            href="editar_usuario.php?id=<?php echo $fila['id']; ?>"
                            class="btn btn-warning btn-sm"
                        >
                            Editar
                        </a>

                        <a
                            href="usuarios.php?eliminar=<?php echo $fila['id']; ?>"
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