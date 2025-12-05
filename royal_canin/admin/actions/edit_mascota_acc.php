<?PHP 

require_once '../../functions/autoload.php';

$id = $_GET['id'] ?? FALSE;

$datosForm = $_POST;
$archivoForm = $_FILES['imagen'];

//echo "<pre>";
//print_r($datosForm);
//echo "</pre>";


try {
    $mascota = Mascota::mascotaId($id);

    if(!empty($archivoForm['tmp_name'])) {
        $imagen = Imagen::subir_img("../../imagenes/mascotas", $archivoForm);
        Imagen::borrar_img("../../imagenes/mascotas/".$mascota->getImagen());
    } else {
        $imagen = $datosForm['imagen_og'];
    }

    $mascota->edit($datosForm['mascota'], $datosForm['alimentacion_recomendada'], $imagen);

    Alerta::addAlerta('success', "La mascota se editó correctamente");

} catch (Exception $e) {
    Alerta::addAlerta('danger', "No se pudo editar la mascota");
}

header('Location: ../index.php?sec=admin_mascotas');

?>