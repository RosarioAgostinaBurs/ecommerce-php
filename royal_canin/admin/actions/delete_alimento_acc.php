<?PHP 

require_once '../../functions/autoload.php';

$id = $_GET['id'] ?? FALSE;

try {
    $alimento = Alimento::producto_id($id);
    Imagen::borrar_img('../../imagenes/productos/'.$alimento->getImagen());
    Imagen::borrar_img('../../imagenes/detalle-producto/'.$alimento->getImagen_individual());
    $alimento->eliminarEtiquetas();
    $alimento->delete();

    Alerta::addAlerta('success', "El alimento se eliminó correctamente");
} catch (Exception $e) {
    if($e->getCode() == 23000) {
        Alerta::addAlerta('danger', 'No se puede eliminar el alimento porque está en una relación con otra entidad');
    } else {
        Alerta::addAlerta('danger', 'No se puedo eliminar el alimento');
    }
}

header('Location: ../index.php?sec=admin_alimentos');

?>