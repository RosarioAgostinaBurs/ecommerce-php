<?PHP 

$id = $_GET['id'] ?? 0;

$productoIndividual = Alimento::producto_id($id);

//echo "<pre>";
//print_r($productoIndividual);
//echo "</pre>";

?>

<section class="row px-3 detalle">
<?PHP if (!empty($productoIndividual)) { ?>

<div class="col-12">
    <h2 class="text-uppercase text-center tit-producto"><?= $productoIndividual->getNombre() ?></h2>
</div>

<div class="col-12 col-lg-6">

    <img src="imagenes/detalle-producto/<?= $productoIndividual->getImagen_individual() ?>" alt="#" class="img-fluid rounded-top-2">

</div>

<div class="col-12 col-lg-6">
    <p class="h2 text-center fw-bold precio-detalle mt-4 py-1"><?= $productoIndividual->precio_formateado($productoIndividual->getPrecio()) ?></p>
    <p><?= $productoIndividual->getDescripcion() ?></p>
    <ul class="list-group list-group-flush">
    <li class="list-group-item">Mascota: <?= $productoIndividual->getMascota()->getMascota() ?></li>
        <li class="list-group-item">Edad de la mascota: <?= $productoIndividual->getEdad()->getEdad() ?></li>
        <li class="list-group-item">Tipo de alimento: <?= $productoIndividual->getComida() ?></li>
        <li class="list-group-item">KG: <?= $productoIndividual->getPeso_bolsa() ?></li>
        <li class="list-group-item">Fecha de vencimiento: <?= $productoIndividual->getVencimiento() ?></li>

        <?PHP if($productoIndividual->getEtiquetas()) { ?>
            <li class="list-group-item"><h3 class="mt-3 fs-4 mb-3 text-darker etiquetas-tit">Etiquetas</h3>
                <?PHP foreach ($productoIndividual->getEtiquetas() as $value) { ?>
                    <p class="txt-ne"><?= $value->getNombre(); ?></p>
                    <p class=""><?= $value->getComposicion(); ?></p>
                <?PHP  } ?>
            </li>
        <?PHP } ?>
    </ul>

    <div class="mt-4">
        <form action="admin/actions/add_carrito_acc.php" method="get" class="row align-items-end">
            <div class="col-12 col-lg-6 mb-2">
                <label for="cantidad">Cantidad</label>
                <input type="number" class="form-control" value="1" name="cantidad" id="cantidad">
            </div>

            <div class="col-12 col-lg-6 mb-2">
                <input type="hidden" value="<?= $productoIndividual->getId() ?>" name="id" id="id">
                <input type="submit" class="btn btn-primary text-uppercase fw-bold px-5 py-2 agregar" value="Agregar al carrito">
            </div>
        </form>
    </div>

</div>

<?PHP } else { ?>
    <div class="col">
        <h2 class="text-center m-5">No se encontró el producto deseado.</h2>
    </div>
<?PHP } ?>

</section>