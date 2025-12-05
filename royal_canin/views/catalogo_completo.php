
<?PHP 

$catalogoCom = Alimento::catalogo_completo();

?>

<section class="row productos px-3" id="productos">
            <div class="col-12"><h2 class="text-uppercase text-center mt-5">Productos</h2></div>

            <?PHP 
            foreach ($catalogoCom as $productoIndividual) {
            ?>

           <div class="col-12 col-md-6 col-lg-4">
                <div class="producto text-dark p-4 rounded-2 mb-4">
                    <h3 class="py-3 px-2 text-uppercase rounded-1 text-end mb-3 text-md-center justify-content-md-center d-md-flex align-items-md-center h5"><?= $productoIndividual->getNombre() ?></h3>
                    <img src="imagenes/productos/<?= $productoIndividual->getImagen() ?>" alt="#" class="img-fluid rounded-top-2">
                    <p class="h2 py-3 text-center precio fw-bold rounded-bottom-2"><?= $productoIndividual->precio_formateado($productoIndividual->getPrecio()) ?></p>
                    <p class="fs-6 py-3 descripcion-producto"><?= $productoIndividual->getDescripcion(); ?></p>
                    <ul class="list-group mb-4">
                        <li class="list-group-item">Mascota: <?= $productoIndividual->getMascota()->getMascota() ?></li>
                        <li class="list-group-item">Edad de la mascota: <?= $productoIndividual->getEdad()->getEdad() ?></li>
                        <li class="list-group-item">Tipo de alimento: <?= $productoIndividual->getComida() ?></li>
                        <li class="list-group-item">Tamaño: <?= $productoIndividual->getPeso_bolsa() ?></li>
                    </ul>
                    <a href="index.php?sec=producto&id=<?= $productoIndividual->getId() ?>" class="btn btn-azul d-block w-100 py-3 text-uppercase fs-5 fw-bold">Comprar</a>
                </div>
            </div>

            <?PHP 
            }
            ?>

</section>