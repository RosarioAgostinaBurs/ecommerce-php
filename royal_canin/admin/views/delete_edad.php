<?PHP 

$id = $_GET['id'] ?? FALSE;
$edad = Edad::edadId($id);

?>

<section class="row px-3 admin justify-content-center v-eliminar">
    <div class="col-12">
        <h2 class="text-uppercase text-center mt-5 mb-4">¿Estas seguro en eliminar esta edad?</h2>
    </div>

    <div class="col-12 text-center">
        <h3>Edad: </h3><p><?= $edad->getEdad() ?></p>
    </div>

    <div class="col-12 text-center">
        <h3>Rango: </h3><p><?= $edad->getRango() ?></p>
        <h3>Descripción de la etapa: </h3><p><?= $edad->getDescripcion() ?></p>

        <a href="actions/delete_edad_acc.php?id=<?= $edad->getId() ?>" role="button" class="btn btn-danger">Eliminar</a>
        <a href="index.php?sec=admin_edades" role="button" class="btn btn-primary">Volver</a>
    </div>


</section>