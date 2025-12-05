<?PHP 

require_once 'functions/autoload.php';

$vista = Vista::validar_vista($_GET['sec'] ?? 'home');

$mascotasTotales = Mascota::listado();
$edadesTotal = Edad::listadoEdad();

$datosUsuario = $_SESSION['login'] ?? false;
Autenticacion::verificar($vista->getRestringida());


$carrito = Carrito::get_carrito();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Royal Canin - <?= $vista->getTitulo() ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>


    <nav class="navbar bg-white sticky-top navbar-expand-lg">
        <div class="container">
            <div class="navbar-brand">
                <h1 class="d-none">Royal Canin</h1>
                <img src="imagenes/logo.png" alt="Logo de la marca Royal Canin" class="img-fluid">
            </div>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>

            <div class="collapse navbar-collapse " id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item text-uppercase fw-bold"><a class="nav-link active" href="index.php?sec=home">Home</a></li>
                    <li class="nav-item text-uppercase fw-bold"><a class="nav-link" href="index.php?sec=catalogo_completo">Catálogo completo</a></li>
                    <li class="nav-item dropdown text-uppercase fw-bold">
                        <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" href="#">Mascotas</a>
                        <ul class="dropdown-menu">
                            <?PHP foreach($mascotasTotales as $masc) { ?>
                                <li><a class="dropdown-item" href="index.php?sec=catalogo_individual&masc=<?= $masc->getId() ?>"><?= $masc->getMascota() ?></a></li>
                            <?PHP } ?>
                        </ul>
                    </li>
                    <li class="nav-item dropdown text-uppercase fw-bold">
                        <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" href="#">Alimento por etapa</a>
                        <ul class="dropdown-menu">
                            <?PHP foreach($edadesTotal as $ed) { ?>
                                <li><a class="dropdown-item" href="index.php?sec=catalogo_individual&alimento=<?= $ed->getId() ?>"><?= $ed->getEdad() ?></a></li>
                            <?PHP } ?>
                        </ul>
                    </li>
                    <li class="nav-item text-uppercase fw-bold"><a class="nav-link" href="index.php?sec=contacto">Contacto</a></li>
                    <li class="nav-item text-uppercase fw-bold"><a class="nav-link" href="index.php?sec=datos_alumna">Alumna</a></li>

                    <li class="nav-item text-uppercase fw-bold"><a class="nav-link position-relative" href="index.php?sec=carrito"><span class="fs-5">🛒</span><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= count($carrito) ?></span></a></li>

                    
                    <?PHP if($datosUsuario) { ?>
                        <li class="nav-item dropdown text-uppercase fw-bold">
                            <a class="nav-link dropdown-toggle text-primary" role="button" data-bs-toggle="dropdown" href="#"><?= $datosUsuario['nombre_completo'] ?? "" ?></a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="index.php?sec=panel_usuario">Panel del usuario</a></li>
                                <li><a class="dropdown-item" href="admin/actions/auth_logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?PHP } ?>

                    <li class="nav-item text-uppercase fw-bold rounded bg-primary-subtle <?= $datosUsuario ? "d-none" : "" ?>"><a class="nav-link active text-primary" href="index.php?sec=login">Login</a></li>
                </ul>
            </div>

        </div>
    </nav>


    <main class="container py-5">

    <?PHP 

        require_once "views/{$vista->getNombre()}.php";

    ?>

    </main>

    <footer class="container-fluid text-md-center">

        <div class="container py-4 fs-5">
            <p>© 2025 Royal Canin Lovers. Todos los derechos reservados.</p>
            <p>Hecho con amor para gatos exigentes y perros con buen paladar.🐾❤️</p>
        </div>
    
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>