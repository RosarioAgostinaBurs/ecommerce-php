<?PHP 

$mascotas = Mascota::listadoCompleto();
$edades = Edad::listadoCompleto();
$etiquetas = Etiqueta::listado_completo();

?>

<section class="row px-3 admin justify-content-center">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5">Agregar un alimento</h2>
        </div>

        <div class="col-12 col-lg-10 mt-5">
            <form method="post" action="actions/add_alimento_acc.php" class="row" enctype="multipart/form-data">

                <div class="col-12 mb-3">
                    <label for="titulo" class="form-label">Nombre</label>
                    <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Ingrese el nombre del alimento" required>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="mascota_id" class="form-label">Mascota</label>
                    <select class="form-select" name="mascota_id" id="mascota_id" required>
                        <option value="" selected disabled>Elija una mascota</option>
                        <?PHP foreach ($mascotas as $mascota) { ?>
                            <option value="<?= $mascota->getId() ?>"><?= $mascota->getMascota() ?></option>
                        <?PHP } ?>
                    </select>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="edad_id" class="form-label">Edad</label>
                    <select class="form-select" name="edad_id" id="edad_id" required>
                        <option value="" selected disabled>Elija una edad / etapa</option>
                        <?PHP foreach ($edades as $edad) { ?>
                            <option value="<?= $edad->getId() ?>"><?= $edad->getEdad() ?></option>
                        <?PHP } ?>
                    </select>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="peso_bolsa" class="form-label">Peso</label>
                    <input type="text" name="peso_bolsa" id="peso_bolsa" class="form-control" placeholder="Peso de la bolsa de alimento" required>
                    <div class="form-text">En kg. o g.</div>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="tipo_comida" class="form-label">Tipo de alimento</label>
                    <select class="form-select" name="tipo_comida" id="tipo_comida" required>
                        <option value="" selected disabled>Elija un tipo de alimento</option>
                        <option>Seco</option>
                        <option>Húmedo</option>
                    </select>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="vencimiento">Fecha de vencimiento:</label>
                    <input type="date" id="vencimiento" name="vencimiento" class="form-control" required>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="number" name="precio" id="precio" class="form-control" required>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="imagen" class="form-label">Imagen para el catálogo</label>
                    <input type="file" name="imagen" id="imagen" class="form-control" required>
                    <div class="form-text">En formato .png</div>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="imagen_detalle" class="form-label">Imagen para el detalle del producto</label>
                    <input type="file" name="imagen_detalle" id="imagen_detalle" class="form-control" required>
                </div>

                <div class="col-12 mb-3">
                        <p>Etiquetas</p>
                        <?PHP foreach ($etiquetas as $etiqueta) { ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="etiquetas[]" value="<?= $etiqueta->getId() ?>"" id="etiquetas_<?= $etiqueta->getId() ?>">
                                <label class="form-check-label" for="etiquetas_<?= $etiqueta->getId() ?>"><?= $etiqueta->getNombre() ?></label>
                            </div>
                        <?PHP } ?>
                </div>
                

                <div class="col-12 mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea name="descripcion" id="descripcion" class="form-control" required></textarea>
                </div>

                <div class="col-12 boton-formulario text-center">
                    <button type="submit" class="btn btn-primary text-uppercase fw-bold px-5 py-2">Agregar</button>
                </div>

            </form>
        </div>
</section>