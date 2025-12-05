
<?PHP 

$id = $_GET['id'] ?? FALSE;
$alimento = Alimento::producto_id($id);

?>

<section class="row px-3 admin justify-content-center v-eliminar">
    <div class="col-12">
        <h2 class="text-uppercase text-center mt-5">¿Estas seguro en eliminar el alimento <?= $alimento->getNombre() ?>?</h2>
    </div>

    <div class="col-12">
        <img src="../imagenes/detalle-producto/<?= $alimento->getImagen_individual() ?>" alt="Imagen del alimento "<?= $alimento->getNombre() ?> class="img-fluid">
    </div>

    <div class="col-12">
        <h3>Mascota: </h3><p><?= $alimento->getMascota()->getMascota() ?></p>
        <h3>Descripción: </h3><p><?= $alimento->getDescripcion() ?></p>

        <a href="actions/delete_alimento_acc.php?id=<?= $alimento->getId() ?>" role="button" class="btn btn-danger">Eliminar</a>
        <a href="index.php?sec=admin_alimentos" role="button" class="btn btn-primary">Volver</a>
    </div>


</section>