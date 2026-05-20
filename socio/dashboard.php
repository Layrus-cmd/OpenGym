<?php

session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "socio"){

    header("Location: ../login.php");
}

include("../config/conexion.php");

$id = $_SESSION['id'];

/* ANUNCIOS */

$anuncios = mysqli_query(

    $conexion,

    "SELECT anuncios.*, usuarios.nombre

    FROM anuncios

    INNER JOIN usuarios
    ON anuncios.empleado_id = usuarios.id

    ORDER BY anuncios.id DESC"
);

/* DATOS USUARIO */

$consulta = mysqli_query(
    $conexion,
    "SELECT * FROM usuarios WHERE id='$id'"
);

$usuario = mysqli_fetch_assoc($consulta);

/* PAGOS */

$pagos = mysqli_query(

    $conexion,

    "SELECT * FROM pagos
    WHERE usuario_id='$id'
    ORDER BY fecha_pago DESC"
);

/* ULTIMO PAGO */

$ultimoPago = mysqli_fetch_assoc(

    mysqli_query(

        $conexion,

        "SELECT * FROM pagos
        WHERE usuario_id='$id'
        ORDER BY fecha_pago DESC
        LIMIT 1"
    )
);

$inicio = "No disponible";
$fin = "No disponible";
$estado = "Sin membresia";

if($ultimoPago){

    $inicio = $ultimoPago['fecha_pago'];

    $fechaFin = strtotime($inicio . " +30 days");

    $fin = date("Y-m-d", $fechaFin);

    if(strtotime(date("Y-m-d")) <= $fechaFin){

        $estado = "Activa";

    }else{

        $estado = "Vencida";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Panel Socio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="container mt-5">

    <!-- HEADER -->

    <div class="card bg-dark text-white p-5 shadow mb-5">

        <h1>
            Bienvenido,
            <?php echo $usuario['nombre']; ?>
        </h1>

        <p class="mt-3">

            Este es tu panel de socio de OpenGym.

        </p>

        <a
            href="../logout.php"
            class="btn btn-danger mt-3"
        >
            Cerrar Sesion
        </a>

    </div>

    <!-- MEMBRESIA -->

    <div class="row mb-5">

        <div class="col-md-4">

            <div class="card bg-dark text-white p-4 shadow">

                <h4>
                    Inicio Membresia
                </h4>

                <h2 class="mt-3">
                    <?php echo $inicio; ?>
                </h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card bg-dark text-white p-4 shadow">

                <h4>
                    Fin Membresia
                </h4>

                <h2 class="mt-3">
                    <?php echo $fin; ?>
                </h2>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card bg-dark text-white p-4 shadow">

                <h4>
                    Estado
                </h4>

                <h2 class="mt-3">

                    <?php
                    if($estado == "Activa"){
                    ?>

                        <span class="text-success">
                            Activa
                        </span>

                    <?php
                    }else{
                    ?>

                        <span class="text-danger">
                            <?php echo $estado; ?>
                        </span>

                    <?php
                    }
                    ?>

                </h2>

            </div>

        </div>

    </div>

    <!-- ANUNCIOS -->

<div class="card bg-dark text-white p-4 shadow mb-5">

    <h3 class="mb-4">
        Anuncios del Gimnasio
    </h3>

    <?php

    while($a = mysqli_fetch_assoc($anuncios)){

    ?>

    <div class="border-bottom pb-4 mb-4">

        <h4>
            <?php echo $a['titulo']; ?>
        </h4>

        <p class="mt-3">

            <?php echo $a['contenido']; ?>

        </p>
<!-- dashboard socio -->
        <small class="text-secondary">

            Publicado por:
            <?php echo $a['nombre']; ?>

            |

            <?php echo $a['fecha']; ?>

        </small>

    </div>

    <?php
    }
    ?>

</div>
    <!-- DATOS -->

    <div class="card bg-dark text-white p-4 shadow mb-5">

        <h3 class="mb-4">
            Tus Datos
        </h3>

        <div class="row">

            <div class="col-md-6">

                <p>

                    <strong>Nombre:</strong>

                    <?php echo $usuario['nombre']; ?>

                </p>

            </div>

            <div class="col-md-6">

                <p>

                    <strong>Apellido:</strong>

                    <?php echo $usuario['apellido']; ?>

                </p>

            </div>

            <div class="col-md-6">

                <p>

                    <strong>Correo:</strong>

                    <?php echo $usuario['email']; ?>

                </p>

            </div>

            <div class="col-md-6">

                <p>

                    <strong>Telefono:</strong>

                    <?php echo $usuario['telefono']; ?>

                </p>

            </div>

        </div>

    </div>

    <!-- PAGOS -->

    <div class="card bg-dark text-white p-4 shadow">

        <h3 class="mb-4">
            Historial de Pagos
        </h3>

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Monto</th>
                    <th>Metodo</th>
                    <th>Fecha</th>

                </tr>

            </thead>

            <tbody>

                <?php

                mysqli_data_seek($pagos, 0);

                while($fila = mysqli_fetch_assoc($pagos)){

                ?>

                <tr>

                    <td>
                        <?php echo $fila['id']; ?>
                    </td>

                    <td>
                        $<?php echo $fila['monto']; ?>
                    </td>

                    <td>
                        <?php echo $fila['metodo_pago']; ?>
                    </td>

                    <td>
                        <?php echo $fila['fecha_pago']; ?>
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