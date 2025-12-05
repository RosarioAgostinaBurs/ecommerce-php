<?PHP 

require_once '../../functions/autoload.php';

$id = $_GET['id'] ?? FALSE;

$datosForm = $_POST;

//echo "<pre>";
//print_r($datosForm);
//echo "</pre>";


try {
    $edad = Edad::edadId($id);

    $edad->edit($datosForm['edad'], $datosForm['rango'], $datosForm['descripcion']);

    Alerta::addAlerta('success', "La edad se editó correctamente");

} catch (Exception $e) {
    Alerta::addAlerta('danger', "No se pudo editar la edad");
}

header('Location: ../index.php?sec=admin_edades');

?>