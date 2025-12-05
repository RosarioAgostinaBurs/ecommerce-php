<?PHP 

require_once '../../functions/autoload.php';

$datosForm = $_POST;

//echo "<pre>";
//print_r($datosForm);
//echo "</pre>";

try {

    Edad::add($datosForm['edad'], $datosForm['rango'], $datosForm['descripcion']);

    Alerta::addAlerta('success', "La edad se añadió correctamente");

} catch(Exception $e) {
    Alerta::addAlerta('danger', "No se pudo agregar la edad");
}

header('Location: ../index.php?sec=admin_edades');

?>