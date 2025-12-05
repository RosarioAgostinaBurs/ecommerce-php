<?PHP 

require_once '../../functions/autoload.php';

$datosForm = $_POST;
$archivoForm = $_FILES['imagen'];
$archivoForm2 = $_FILES['imagen_detalle'];

echo "<pre>";
print_r($datosForm);
echo "</pre>";

echo "<pre>";
print_r($archivoForm);
echo "</pre>";


echo "<pre>";
print_r($archivoForm2);
echo "</pre>";


try {
    $imagen = Imagen::subir_img("../../imagenes/productos", $archivoForm);
    $imagen_detalle = Imagen::subir_img("../../imagenes/detalle-producto", $archivoForm2);

    $idAl = Alimento::add($datosForm["mascota_id"], $datosForm["edad_id"], $datosForm["titulo"], $datosForm["peso_bolsa"],
                    $datosForm["vencimiento"], $datosForm["tipo_comida"],
                    $datosForm["descripcion"], $imagen, $imagen_detalle, $datosForm["precio"]);

    
    if(isset($datosForm['etiquetas'])){
        foreach ($datosForm['etiquetas'] as $etiquetaId) {
            Alimento::add_etiqueta($idAl, $etiquetaId);
        }
    }

    Alerta::addAlerta('success', "El alimento se añadió correctamente");

} catch (Exception $e) {
    Alerta::addAlerta('danger', "No se pudo agregar el alimento");
}

header('Location: ../index.php?sec=admin_alimentos');

?>