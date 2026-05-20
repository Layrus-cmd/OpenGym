<?php

session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "empleado"){

    header("Location: ../login.php");
}

include("../config/conexion.php");

/* REGISTRAR SOCIO */

if(isset($_POST['registrar'])){

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    mysqli_query(

        $conexion,

        "INSERT INTO usuarios
        (nombre, apellido, email, telefono, password, rol)

        VALUES

        ('$nombre','$apellido','$email','$telefono','$password','socio')"
    );
}

/* ELIMINAR SOCIO */

if(isset($_GET['eliminar'])){

    $id = $_GET['eliminar'];

    mysqli_query(

        $conexion,

        "DELETE FROM usuarios
        WHERE id='$id'
        AND rol='socio'"
    );

    header("Location: dashboard.php");
}

/* REGISTRAR PAGO */

if(isset($_POST['pago'])){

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

/* BUSCADOR */

$busqueda = "";

if(isset($_GET['buscar'])){

    $busqueda = $_GET['busqueda'];

    $socios = mysqli_query(

        $conexion,

        "SELECT * FROM usuarios

        WHERE rol='socio'

        AND (

            nombre LIKE '%$busqueda%'

            OR

            id LIKE '%$busqueda%'
        )"
    );

}else{

    $socios = mysqli_query(

        $conexion,

        "SELECT * FROM usuarios
        WHERE rol='socio'"
    );
}

/* PAGOS */

$pagos = mysqli_query(

    $conexion,

    "SELECT pagos.*, usuarios.nombre

    FROM pagos

    INNER JOIN usuarios
    ON pagos.usuario_id = usuarios.id

    ORDER BY pagos.id DESC
    LIMIT 5"
);

?>

<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">

    <title>Panel Empleado</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

<div class="container mt-5">

    <!-- HEADER -->

    <div class="card bg-dark text-white p-5 shadow mb-5">

        <h1>
            Bienvenido,
            <?php echo $_SESSION['nombre']; ?>
        </h1>

        <p class="mt-3">

            Panel de empleado de OpenGym

        </p>

        <a
            href="../logout.php"
            class="btn btn-danger mt-3"
        >
            Cerrar Sesion
        </a>

    </div>

    <!-- REGISTRAR SOCIO -->

    <div class="card bg-dark text-white p-4 shadow mb-5">

        <h3 class="mb-4">
            Registrar Socio
        </h3>

        <form method="POST">

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nombre
                    </label>

                    <input
                        type="text"
                        name="nombre"
                        class="form-control bg-dark text-white"
                        required
                    >

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Apellido
                    </label>

                    <input
                        type="text"
                        name="apellido"
                        class="form-control bg-dark text-white"
                        required
                    >

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Correo
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control bg-dark text-white"
                        required
                    >

                </div>

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Telefono
                    </label>

                    <input
                        type="text"
                        name="telefono"
                        class="form-control bg-dark text-white"
                        required
                    >

                </div>

                <div class="col-md-12 mb-4">

                    <label class="form-label">
                        Contraseña
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control bg-dark text-white"
                        required
                    >

                </div>

            </div>

            <button
                type="submit"
                name="registrar"
                class="btn btn-danger"
            >
                Registrar Socio
            </button>

        </form>

    </div>

    <!-- REGISTRAR PAGO -->

    <div class="card bg-dark text-white p-4 shadow mb-5">

        <h3 class="mb-4">
            Registrar Pago
        </h3>

        <form method="POST">

            <div class="row">

                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        Socio
                    </label>

                    <select
                        name="usuario"
                        class="form-select bg-dark text-white"
                    >

                        <?php
// mejora
                        $lista = mysqli_query(

                            $conexion,

                            "SELECT * FROM usuarios
                            WHERE rol='socio'"
                        );

                        while($u = mysqli_fetch_assoc($lista)){

                        ?>

                        <option value="<?php echo $u['id']; ?>">

                            <?php echo $u['nombre']; ?>

                        </option>

                        <?php
                        }
                        ?>

                    </select>

                </div>

                <div class="col-md-3 mb-3">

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

                <div class="col-md-3 mb-3">

                    <label class="form-label">
                        Metodo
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

                <div class="col-md-3 mb-3">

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

            </div>

            <button
                type="submit"
                name="pago"
                class="btn btn-success"
            >
                Registrar Pago
            </button>

        </form>

    </div>

    <!-- BUSCADOR -->

    <div class="card bg-dark text-white p-4 shadow mb-4">

        <h3 class="mb-4">
            Buscar Socio
        </h3>

        <form method="GET">

            <div class="row">

                <div class="col-md-10">

                    <input
                        type="text"
                        name="busqueda"
                        class="form-control bg-dark text-white"
                        placeholder="Buscar por nombre o ID"
                        value="<?php echo $busqueda; ?>"
                    >

                </div>

                <div class="col-md-2">

                    <button
                        type="submit"
                        name="buscar"
                        class="btn btn-danger w-100"
                    >
                        Buscar
                    </button>

                </div>

            </div>

        </form>

    </div>

    <!-- SOCIOS -->

    <div class="card bg-dark text-white p-4 shadow mb-5">

        <h3 class="mb-4">
            Socios Registrados
        </h3>

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Telefono</th>
                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

                <?php

                while($s = mysqli_fetch_assoc($socios)){

                ?>

                <tr>

                    <td>
                        <?php echo $s['id']; ?>
                    </td>

                    <td>
                        <?php echo $s['nombre']; ?>
                    </td>

                    <td>
                        <?php echo $s['email']; ?>
                    </td>

                    <td>
                        <?php echo $s['telefono']; ?>
                    </td>

                    <td>

                        <a
                            href="dashboard.php?eliminar=<?php echo $s['id']; ?>"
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

    <!-- PAGOS -->

    <div class="card bg-dark text-white p-4 shadow">

        <h3 class="mb-4">
            Pagos Recientes
        </h3>

        <table class="table table-dark table-hover">

            <thead>

                <tr>

                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Monto</th>
                    <th>Metodo</th>
                    <th>Fecha</th>

                </tr>

            </thead>

            <tbody>

                <?php

                while($p = mysqli_fetch_assoc($pagos)){

                ?>

                <tr>

                    <td>
                        <?php echo $p['id']; ?>
                    </td>

                    <td>
                        <?php echo $p['nombre']; ?>
                    </td>

                    <td>
                        $<?php echo $p['monto']; ?>
                    </td>

                    <td>
                        <?php echo $p['metodo_pago']; ?>
                    </td>

                    <td>
                        <?php echo $p['fecha_pago']; ?>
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