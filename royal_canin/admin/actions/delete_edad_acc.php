<?PHP 

require_once '../../functions/autoload.php';

$id = $_GET['id'] ?? FALSE;

try {
    $edad = Edad::edadId($id);
    $edad->delete();

    Alerta::addAlerta('success', "La edad se eliminó correctamente");
} catch (Exception $e) {
    if($e->getCode() == 23000) {
        Alerta::addAlerta('danger', 'No se puede eliminar la edad porque está en una relación con otra entidad');
    } else {
        Alerta::addAlerta('danger', 'No se puedo eliminar la edad');
    }
}

header('Location: ../index.php?sec=admin_edades');

?>