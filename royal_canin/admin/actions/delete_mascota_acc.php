<?PHP 

require_once '../../functions/autoload.php';

$id = $_GET['id'] ?? FALSE;

try {
    $mascota = Mascota::mascotaId($id);
    $mascota->delete();
    Imagen::borrar_img('../../imagenes/mascotas/'.$mascota->getImagen());

    Alerta::addAlerta('success', "La mascota se eliminó correctamente");
} catch (Exception $e) {

    if($e->getCode() == 23000) {
        Alerta::addAlerta('danger', 'No se puede eliminar la mascota porque está en una relación con otra entidad');
    } else {
        Alerta::addAlerta('danger', 'No se puedo eliminar la mascota');
    }
    
}

header('Location: ../index.php?sec=admin_mascotas');

?>