<?php

session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){

    header("Location: ../login.php");
}

include("../config/conexion.php");

/* AGREGAR PAGO */

if(isset($_POST['agregar'])){

    $usuario = $_POST['usuario'];
    $monto = $_POST['monto'];
    $metodo = $_POST['metodo'];
    $fecha = $_POST['fecha'];

    mysqli_query(

        $conexion,

        "INSERT INTO pagos
        (usuario_id, monto, metodo_pago, fecha_pago)

        VALUES

        ('$usuario','$monto','$metodo','$fecha')"
    );
}

/* ELIMINAR */

if(isset($_GET['eliminar'])){

    $id = $_GET['eliminar'];

    mysqli_query(
        $conexion,
        "DELETE FROM pagos WHERE id='$id'"
    );

    header("Location: pagos.php");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Pagos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-4">
<!-- gestor de pagos -->
        <h1>
            Gestion de Pagos
        </h1>

        <a href="dashboard.php" class="btn btn-danger">
            Volver
        </a>

    </div>

    <!-- FORMULARIO -->

    <div class="card bg-dark text-white p-4 shadow mb-5">

        <h3 class="mb-4">
            Registrar Pago
        </h3>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Usuario
                </label>

                <select
                    name="usuario"
                    class="form-select bg-dark text-white"
                    required
                >

                    <?php

                    $usuarios = mysqli_query(
                        $conexion,
                        "SELECT * FROM usuarios"
                    );

                    while($u = mysqli_fetch_assoc($usuarios)){

                    ?>

                    <option value="<?php echo $u['id']; ?>">

                        <?php echo $u['nombre']; ?>

                    </option>

                    <?php
                    }
                    ?>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Monto
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="monto"
                    class="form-control bg-dark text-white"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Metodo de Pago
                </label>

                <select
                    name="metodo"
                    class="form-select bg-dark text-white"
                >

                    <option>
                        Efectivo
                    </option>

                    <option>
                        Tarjeta
                    </option>

                    <option>
                        Transferencia
                    </option>

                </select>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Fecha
                </label>

                <input
                    type="date"
                    name="fecha"
                    class="form-control bg-dark text-white"
                    required
                >

            </div>

            <button
                type="submit"
                name="agregar"
                class="btn btn-danger"
            >
                Registrar Pago
            </button>

        </form>

    </div>

    <!-- TABLA -->

    <div class="card bg-dark text-white p-4 shadow">

        <h3 class="mb-4">
            Historial de Pagos
        </h3>

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Monto</th>
                    <th>Metodo</th>
                    <th>Fecha</th>
                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $consulta = mysqli_query(

                    $conexion,

                    "SELECT pagos.*, usuarios.nombre
                    FROM pagos
                    INNER JOIN usuarios
                    ON pagos.usuario_id = usuarios.id"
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
                        $<?php echo $fila['monto']; ?>
                    </td>

                    <td>
                        <?php echo $fila['metodo_pago']; ?>
                    </td>

                    <td>
                        <?php echo $fila['fecha_pago']; ?>
                    </td>

                    <td>

                        <a
                            href="pagos.php?eliminar=<?php echo $fila['id']; ?>"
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