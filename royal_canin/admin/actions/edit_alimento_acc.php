<?PHP 

require_once '../../functions/autoload.php';

$id = $_GET['id'] ?? FALSE;

$datosForm = $_POST;
$archivoForm = $_FILES['imagen'] ?? false;
$archivoForm2 = $_FILES['imagen_detalle'] ?? false;


try {
    $alimento = Alimento::producto_id($id);
    $alimento->eliminarEtiquetas();

    if(isset($datosForm['etiquetas'])) {
        foreach($datosForm['etiquetas'] as $etiqueta_id) {
            $alimento->add_etiqueta($id, $etiqueta_id);
        }
    }

    if(!empty($archivoForm['tmp_name'])) {
        $imagen = Imagen::subir_img("../../imagenes/productos", $archivoForm);
        Imagen::borrar_img("../../imagenes/productos/".$alimento->getImagen());
    } else {
        $imagen = $datosForm['imagen_og'];
    }


    if(!empty($archivoForm2['tmp_name'])) {
        $imagen_detalle = Imagen::subir_img("../../imagenes/detalle-producto", $archivoForm2);
        Imagen::borrar_img("../../imagenes/detalle-producto/".$alimento->getImagen_individual());
    } else {
        $imagen_detalle = $datosForm['imagen_og2'];
    }


    $alimento->edit(
        $datosForm['mascota_id'],
        $datosForm['edad_id'],
        $datosForm['titulo'],
        $datosForm['peso_bolsa'],
        $datosForm['vencimiento'],
        $datosForm['tipo_comida'],
        $datosForm['descripcion'],
        $imagen, $imagen_detalle,
        $datosForm['precio']
    );

    Alerta::addAlerta('success', "El alimento se editó correctamente");


} catch (Exception $e) {
    Alerta::addAlerta('danger', "No se pudo editar el alimento");
}

header('Location: ../index.php?sec=admin_alimentos');

?>