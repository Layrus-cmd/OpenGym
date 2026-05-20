<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>OpenGym</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">

</head>

<body class="bg-dark text-white">

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">

    <div class="container">

        <a class="navbar-brand fw-bold text-danger" href="index.php">
            OPEN GYM
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menu"
        >

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">

                    <a class="nav-link text-white" href="index.php">
                        Inicio
                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link text-white" href="acercade.php">
                        Acerca de
                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link text-white" href="planes.php">
                        Planes
                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link text-white" href="contacto.php">
                        Contacto
                    </a>

                </li>

                <li class="nav-item ms-3">

                    <a class="btn btn-danger" href="login.php">
                        Login
                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- HERO -->

<section class="container text-center py-5">

    <h1 class="display-3 fw-bold">
        OPEN GYM
    </h1>

    <p class="lead mt-4">

        Plataforma web para la gestion administrativa de gimnasios

    </p>

    <div class="mt-5">

        <a href="planes.php" class="btn btn-danger btn-lg me-3">
            Ver Planes
        </a>

        <a href="contacto.php" class="btn btn-outline-light btn-lg">
            Contacto
        </a>

    </div>

</section>

<!-- VENTAJAS -->

<section class="container py-5">

    <h2 class="text-center mb-5">
        ¿Por que elegirnos?
    </h2>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card bg-dark text-white p-4 shadow h-100">

                <h3>
                    Planes Accesibles
                </h3>

                <p class="mt-3">

                    Contamos con diferentes planes adaptados
                    a las necesidades de cada usuario.

                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card bg-dark text-white p-4 shadow h-100">

                <h3>
                    Gestion Moderna
                </h3>

                <p class="mt-3">

                    Administra pagos, membresias y usuarios
                    de forma sencilla y rapida.

                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card bg-dark text-white p-4 shadow h-100">

                <h3>
                    Acceso Rapido
                </h3>

                <p class="mt-3">

                    Plataforma accesible desde cualquier
                    dispositivo con internet.

                </p>

            </div>

        </div>

    </div>

</section>

<!-- footer -->


<footer class="bg-black text-white mt-5 py-4">

    <div class="container">

        <h3 class="text-danger">
            OpenGym
        </h3>

        <p class="mt-3">

            Ciudad Apodaca, Nuevo Leon

        </p>

        <p>

            contacto@opengym.com

        </p>

        <p>

            +52 81 1234 5678

        </p>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
<!-- OpenGym -->
</body>
</html>