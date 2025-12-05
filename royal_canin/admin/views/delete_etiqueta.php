<?PHP 

$id = $_GET['id'] ?? FALSE;
$etiqueta = Etiqueta::etiquetaId($id);

?>

<section class="row px-3 admin justify-content-center v-eliminar">
    <div class="col-12">
        <h2 class="text-uppercase text-center mt-5 mb-4">¿Estas seguro en eliminar esta etiqueta?</h2>
    </div>

    <div class="col-12 text-center">
        <h3>Nombre de la etiqueta: </h3><p><?= $etiqueta->getNombre() ?></p>
    </div>

    <div class="col-12 text-center">
        <h3>Composición: </h3><p><?= $etiqueta->getComposicion() ?></p>

        <a href="actions/delete_etiqueta_acc.php?id=<?= $etiqueta->getId() ?>" role="button" class="btn btn-danger">Eliminar</a>
        <a href="index.php?sec=admin_etiquetas" role="button" class="btn btn-primary">Volver</a>
    </div>


</section>