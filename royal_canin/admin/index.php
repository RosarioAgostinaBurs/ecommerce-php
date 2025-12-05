<?PHP 

require_once '../functions/autoload.php';

$vista = Vista::validar_vista($_GET['sec'] ?? 'dashboard');


//echo "<pre>";
//print_r();
//echo "</pre>";

$datosUsuario = $_SESSION['login'] ?? false;

Autenticacion::verificar($vista->getRestringida());

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador - <?= $vista->getTitulo() ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>


    <nav class="navbar bg-white sticky-top navbar-expand-lg">
        <div class="container">
            <div class="navbar-brand">
                <h1 class="h5">Panel de administración</h1>
            </div>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>

                <div class="collapse navbar-collapse " id="menu">
                    <ul class="navbar-nav ms-auto">
                        <?PHP if($datosUsuario) { ?>
                            <li class="nav-item text-uppercase fw-bold"><a class="nav-link active" href="index.php?sec=dashboard">Dashboard</a></li>

                            <li class="nav-item dropdown text-uppercase fw-bold">
                                <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown" href="#">Administradores</a>
                                <ul class="dropdown-menu">
                                    <li class="nav-item text-uppercase fw-bold"><a class="nav-link active" href="index.php?sec=admin_alimentos">Admin alimentos</a></li>
                                    <li class="nav-item text-uppercase fw-bold"><a class="nav-link active" href="index.php?sec=admin_mascotas">Admin mascotas</a></li>
                                    <li class="nav-item text-uppercase fw-bold"><a class="nav-link active" href="index.php?sec=admin_edades">Admin edades</a></li>
                                    <li class="nav-item text-uppercase fw-bold"><a class="nav-link active" href="index.php?sec=admin_etiquetas">Admin etiquetas</a></li>
                                </ul>
                            </li>

                            <li class="nav-item text-uppercase fw-bold rounded bg-primary-subtle mx-2 usuario-ad"><a class="nav-link active text-primary" href="../index.php?sec=panel_usuario"><?= $datosUsuario['nombre_completo'] ?? "" ?></a>
                        <?PHP } ?>
                        <li class="nav-item text-uppercase fw-bold rounded bg-primary-subtle usuario-ad <?= $datosUsuario ? "d-none" : "" ?>"><a class="nav-link active text-primary" href="index.php?sec=login">Login</a></li>
                        <li class="nav-item text-uppercase fw-bold rounded bg-primary-subtle usuario-ad mx-2 <?= $datosUsuario ? "" : "d-none" ?>"><a class="nav-link active text-primary" href="actions/auth_logout.php?admin=1">Logout</a></li>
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
            <p>Programación II | Rosario Agostina Burs</p>
        </div>
    
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>