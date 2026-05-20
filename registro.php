<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include("config/conexion.php");

if(isset($_POST['registrar'])){

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $password = $_POST['password'];
    $rol = $_POST['rol'];

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios(nombre, apellido, email, telefono, password, rol)
            VALUES('$nombre','$apellido','$email','$telefono','$passwordHash','$rol')";

    $resultado = mysqli_query($conexion, $sql);

    if($resultado){

        $mensaje = "Usuario registrado correctamente";

    }else{

        if(mysqli_errno($conexion) == 1062){

            $error = "Ese correo ya esta registrado";

        }else{

            $error = "Error al registrar";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Registro OpenGym</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="container">

    <div class="row justify-content-center align-items-center min-vh-100">

        <div class="col-md-6">

            <div class="card p-5 shadow bg-dark text-white">

                <h2 class="text-center mb-4 text-white">
                    Registro OpenGym
                </h2>

                <?php
                if(isset($mensaje)){
                ?>

                    <div class="alert alert-success">
                        <?php echo $mensaje; ?>
                    </div>

                <?php
                }
                ?>

                <?php
                if(isset($error)){
                ?>

                    <div class="alert alert-danger">
                        <?php echo $error; ?>
                    </div>

                <?php
                }
                ?>

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Nombre
                        </label>

                        <input
                            type="text"
                            name="nombre"
                            class="form-control bg-dark text-white"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Apellido
                        </label>

                        <input
                            type="text"
                            name="apellido"
                            class="form-control bg-dark text-white"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Correo
                        </label>

                        <input
                            type="email"
                            name="email"
                            class="form-control bg-dark text-white"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Telefono
                        </label>

                        <input
                            type="text"
                            name="telefono"
                            class="form-control bg-dark text-white"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-white">
                            Contraseña
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control bg-dark text-white"
                            required
                        >

                    </div>

                    <div class="mb-4">

                        <label class="form-label text-white">
                            Rol
                        </label>

                        <select
                            name="rol"
                            class="form-select bg-dark text-white"
                        >

                            <option value="socio">
                                Socio
                            </option>

                            <option value="empleado">
                                Empleado
                            </option>

                            <option value="admin">
                                Administrador
                            </option>

                        </select>

                    </div>

                    <button
                        type="submit"
                        name="registrar"
                        class="btn btn-danger w-100"
                    >
                        Registrarse
                    </button>

                </form>

                <div class="text-center mt-3">

                    <a href="login.php" class="text-white">
                        ¿Ya tienes cuenta? Inicia sesion
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>