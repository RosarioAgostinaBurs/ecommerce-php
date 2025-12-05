<?PHP 

$id = $_GET['id'] ?? FALSE;
$mascota = Mascota::mascotaId($id);


//echo "<pre>";
//print_r($mascota);
//echo "</pre>";

?>

<section class="row px-3 admin justify-content-center">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5">Editar una mascota</h2>
        </div>

        <div class="col-12 col-lg-10 mt-5">
            <form method="post" action="actions/edit_mascota_acc.php?id=<?= $mascota->getId() ?>" class="row" enctype="multipart/form-data">

                <div class="col-12 mb-3">
                    <label for="mascota" class="form-label">Masocta</label>
                    <input type="text" name="mascota" id="mascota" class="form-control" value="<?= $mascota->getMascota() ?>" required>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="imagen" class="form-label">Imagen actual</label>
                    <img src="../imagenes/mascotas/<?= $mascota->getImagen() ?>" alt="Imagen de un <?= $mascota->getMascota() ?>" class="img-fluid">
                    <input type="hidden" name="imagen_og" id="imagen_og" class="form-control" value="<?= $mascota->getImagen() ?>">
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="imagen" class="form-label">Reemplazar imagen</label>
                    <input type="file" name="imagen" id="imagen" class="form-control">
                </div>

                <div class="col-12 mb-3">
                    <label for="alimentacion_recomendada" class="form-label">Alimentacion recomendada</label>
                    <textarea name="alimentacion_recomendada" id="alimentacion_recomendada" class="form-control" required><?= $mascota->getAlimentacion_recomendada() ?></textarea>
                </div>

                <div class="col-12 boton-formulario text-center">
                    <button type="submit" class="btn btn-primary text-uppercase fw-bold px-5 py-2">Editar</button>
                </div>

            </form>
        </div>
</section>