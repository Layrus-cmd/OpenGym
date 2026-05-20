<?php

session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){

    header("Location: ../login.php");
}

include("../config/conexion.php");

/* OBTENER ID */

$id = $_GET['id'];

$consulta = mysqli_query(
    $conexion,
    "SELECT * FROM usuarios WHERE id='$id'"
);

$usuario = mysqli_fetch_assoc($consulta);

/* ACTUALIZAR */

if(isset($_POST['actualizar'])){

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $rol = $_POST['rol'];

    mysqli_query(
        $conexion,

        "UPDATE usuarios
        SET

        nombre='$nombre',
        apellido='$apellido',
        email='$email',
        rol='$rol'

        WHERE id='$id'"
    );

    header("Location: usuarios.php");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Editar Usuario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="card bg-dark text-white p-5 shadow">

        <h1 class="mb-4">
            Editar Usuario
        </h1>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Nombre
                </label>

                <input
                    type="text"
                    name="nombre"
                    class="form-control bg-dark text-white"

                    value="<?php echo $usuario['nombre']; ?>"

                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Apellido
                </label>

                <input
                    type="text"
                    name="apellido"
                    class="form-control bg-dark text-white"

                    value="<?php echo $usuario['apellido']; ?>"

                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Correo
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control bg-dark text-white"

                    value="<?php echo $usuario['email']; ?>"

                    required
                >

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Rol
                </label>

                <select
                    name="rol"
                    class="form-select bg-dark text-white"
                >

                    <option value="admin"
                    <?php
                    if($usuario['rol'] == "admin") echo "selected";
                    ?>
                    >
                        Admin
                    </option>

                    <option value="empleado"
                    <?php
                    if($usuario['rol'] == "empleado") echo "selected";
                    ?>
                    >
                        Empleado
                    </option>

                    <option value="socio"
                    <?php
                    if($usuario['rol'] == "socio") echo "selected";
                    ?>
                    >
                        Socio
                    </option>

                </select>
<!-- editar usuario -->
            </div>

            <button
                type="submit"
                name="actualizar"
                class="btn btn-danger"
            >
                Actualizar
            </button>

            <a
                href="usuarios.php"
                class="btn btn-secondary"
            >
                Cancelar
            </a>

        </form>

    </div>

</div>

</body>
</html>