<?PHP 

$id = $_GET['id'] ?? FALSE;
$mascota = Mascota::mascotaId($id);

?>

<section class="row px-3 admin justify-content-center v-eliminar">
    <div class="col-12">
        <h2 class="text-uppercase text-center mt-5">¿Estas seguro en eliminar esta mascota?</h2>
    </div>

    <div class="col-12">
        <img src="../imagenes/mascotas/<?= $mascota->getImagen() ?>" alt="Imagen de un "<?= $mascota->getMascota() ?> class="img-fluid">
    </div>

    <div class="col-12">
        <h3>Mascota: </h3><p><?= $mascota->getMascota() ?></p>
        <h3>Alimentación recomendada: </h3><p><?= $mascota->getAlimentacion_recomendada() ?></p>

        <a href="actions/delete_mascota_acc.php?id=<?= $mascota->getId() ?>" role="button" class="btn btn-danger">Eliminar</a>
        <a href="index.php?sec=admin_mascotas" role="button" class="btn btn-primary">Volver</a>
    </div>


</section>