<!DOCTYPE html>
<html lang="es">
<head>
<!-- pagina de contacto -->
    <meta charset="UTF-8">

    <title>Contacto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
<!-- contacto -->
</head>
<body class="bg-dark text-white">

<div class="container py-5">

    <a href="index.php" class="btn btn-danger mb-5">
        Volver
    </a>

    <h1 class="text-center mb-5">
        Contacto
    </h1>

    <div class="card bg-dark text-white p-5 shadow">

        <form>

            <div class="mb-4">

                <label class="form-label">
                    Nombre
                </label>

                <input
                    type="text"
                    class="form-control bg-dark text-white"
                >

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Correo
                </label>

                <input
                    type="email"
                    class="form-control bg-dark text-white"
                >

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Mensaje
                </label>

                <textarea
                    rows="5"
                    class="form-control bg-dark text-white"
                ></textarea>

            </div>

            <button class="btn btn-danger">
                Enviar
            </button>

        </form>

    </div>

</div>

</body>
</html>