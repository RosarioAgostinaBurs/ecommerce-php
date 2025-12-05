<?PHP 

session_start();

function cargarClasses($clase) {

    $archivo = __DIR__ . "/../classes/$clase.php";

    if(file_exists($archivo)) {
        require_once $archivo;
    } else {
        die("No se pudo cargar la clase $clase");
    }

}

spl_autoload_register('cargarClasses');

?>