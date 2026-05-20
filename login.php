<?php
// login de usuarios opengym
session_start();

include("config/conexion.php");

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE email='$email'";
    $resultado = mysqli_query($conexion, $sql);

    if(mysqli_num_rows($resultado) > 0){

        $usuario = mysqli_fetch_assoc($resultado);

        if(password_verify($password, $usuario['password'])){

            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];

            if($usuario['rol'] == "admin"){

                header("Location: admin/dashboard.php");

            }elseif($usuario['rol'] == "empleado"){

                header("Location: empleado/dashboard.php");

            }else{

                header("Location: socio/dashboard.php");

            }

        }else{

            $error = "Contraseña incorrecta";

        }

    }else{

        $error = "Usuario no encontrado";

    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Login OpenGym</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-5">

            <div class="card p-5 shadow bg-dark text-white">

                <h2 class="text-center mb-4 text-white">
                    Iniciar Sesion
                </h2>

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
                            Contraseña
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control bg-dark text-white"
                            required
                        >

                    </div>

                    <button
                        type="submit"
                        name="login"
                        class="btn btn-danger w-100"
                    >
                        Ingresar
                    </button>

                </form>

                <div class="text-center mt-3">

                    <a href="registro.php" class="text-white">
                        ¿No tienes cuenta? Registrate
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html> 