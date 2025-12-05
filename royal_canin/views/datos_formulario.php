<?PHP 

$datos = $_POST;

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos del formulario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="bg-dark">

<main class="container p-4">
    <section class="row px-3">
                <div class="col-12 bg-light p-4 rounded-4">

                    <div class="text-center">
                        <h1 class="text-center h2 mb-4 bg-dark p-2 text-light rounded-3">Datos del formulario</h1>

                        <h2 class="h2">Bienvenido/a <?= $datos["nombre"] ?> </h2>
                        <p>Tu email es: <?= $datos["email"] ?> </p>
                        <p>Tu teléfono es: <?= $datos["telefono"] ?> </p>
                        <p>Tu mensaje: <?= $datos["comentario"] ?> </p>

                        <a href="../index.php?sec=home" class="btn btn-outline-dark">Home</a>
                    </div>

                </div>
    </section>
</main>

</body>