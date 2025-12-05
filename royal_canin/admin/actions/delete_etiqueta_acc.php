<?PHP 

require_once '../../functions/autoload.php';

$id = $_GET['id'] ?? FALSE;

try {
    $etiqueta = Etiqueta::etiquetaId($id);
    $etiqueta->delete();

    Alerta::addAlerta('success', "La etiqueta se eliminó correctamente");
} catch (Exception $e) {
    if($e->getCode() == 23000) {
        Alerta::addAlerta('danger', 'No se puede eliminar la etiqueta porque está en una relación con otra entidad');
    } else {
        Alerta::addAlerta('danger', 'No se puedo eliminar la etiqueta');
    }
}

header('Location: ../index.php?sec=admin_etiquetas');

?>