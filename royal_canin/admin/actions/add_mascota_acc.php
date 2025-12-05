<?PHP 

require_once '../../functions/autoload.php';

$datosForm = $_POST;
$archivoForm = $_FILES['imagen'];

//echo "<pre>";
//print_r($datosForm);
//echo "</pre>";

try {
    $imagen = Imagen::subir_img("../../imagenes/mascotas", $archivoForm);

    Mascota::add($datosForm['mascota'], $datosForm['alimentacion_recomendada'], $imagen);

    Alerta::addAlerta('success', "La mascota se añadió correctamente");

} catch(Exception $e) {
    
    Alerta::addAlerta('danger', "No se pudo agregar la mascota");
}

header('Location: ../index.php?sec=admin_mascotas');

?>