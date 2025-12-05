<?PHP 

require_once '../../functions/autoload.php';

$datosLogeo = $_POST;

echo "<pre>";
print_r($datosLogeo);
echo "</pre>";

$login = Autenticacion::login($datosLogeo['nombre_usuario'], $datosLogeo['contrasena']);


if($login) {

    if($login == 'usuario') {
        header('Location: ../../index.php?sec=panel_usuario');
    } else {
        header('Location: ../index.php?sec=dashboard');
    }

} else {
    header('Location: ../../index.php?sec=login');
}


?>