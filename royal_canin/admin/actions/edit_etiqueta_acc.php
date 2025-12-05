<?PHP 

require_once '../../functions/autoload.php';

$id = $_GET['id'] ?? FALSE;

$datosForm = $_POST;

//echo "<pre>";
//print_r($datosForm);
//echo "</pre>";


try {
    $etiqueta = Etiqueta::etiquetaId($id);

    $etiqueta->edit($datosForm['nombre'], $datosForm['composicion']);

    Alerta::addAlerta('success', "La etiqueta se editó correctamente");

} catch (Exception $e) {
    Alerta::addAlerta('danger', "No se pudo editar la etiqueta");
}

header('Location: ../index.php?sec=admin_etiquetas');

?>