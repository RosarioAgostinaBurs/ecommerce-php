<?PHP 

require_once '../../functions/autoload.php';

$datosForm = $_POST;


try {

    Etiqueta::add($datosForm['nombre'], $datosForm['composicion']);

    Alerta::addAlerta('success', "La etiqueta se añadió correctamente");

} catch(Exception $e) {
    Alerta::addAlerta('danger', "No se pudo agregar la etiqueta");
}

header('Location: ../index.php?sec=admin_etiquetas');

?>