<?PHP 

$id = $_GET['id'] ?? FALSE;
$alimento = Alimento::producto_id($id);

$mascotas = Mascota::listadoCompleto();
$edades = Edad::listadoCompleto();
$etiquetas = Etiqueta::listado_completo();

$etiquetaSelec = $alimento->getEtiquetas_ids();

?>

<section class="row px-3 admin justify-content-center edit-al">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5">Editar <?= $alimento->getNombre() ?></h2>
        </div>

        <div class="col-12 col-lg-10 mt-5">
            <form method="post" action="actions/edit_alimento_acc.php?id=<?= $alimento->getId() ?>" class="row" enctype="multipart/form-data">

                <div class="col-12 mb-3">
                    <label for="titulo" class="form-label">Nombre</label>
                    <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Ingrese el nombre del alimento" value="<?= $alimento->getNombre() ?>" required>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="mascota_id" class="form-label">Mascota</label>
                    <select class="form-select" name="mascota_id" id="mascota_id" required>
                        <?PHP foreach ($mascotas as $mascota) { ?>
                            <option value="<?= $mascota->getId() ?>" <?= $mascota->getId() == $alimento->getMascota()->getId() ? "selected" : "" ?>><?= $mascota->getMascota() ?></option>
                        <?PHP } ?>
                    </select>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="edad_id" class="form-label">Edad</label>
                    <select class="form-select" name="edad_id" id="edad_id" required>
                        <?PHP foreach ($edades as $edad) { ?>
                            <option value="<?= $edad->getId() ?>" <?= $edad->getId() == $alimento->getEdad()->getId() ? "selected" : "" ?>><?= $edad->getEdad() ?></option>
                        <?PHP } ?>
                    </select>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="peso_bolsa" class="form-label">Peso</label>
                    <input type="text" name="peso_bolsa" id="peso_bolsa" class="form-control" placeholder="Peso de la bolsa de alimento" value="<?= $alimento->getPeso_bolsa() ?>" required>
                    <div class="form-text">En kg. o g.</div>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="tipo_comida" class="form-label">Tipo de alimento</label>
                    <select class="form-select" name="tipo_comida" id="tipo_comida" required>
                        <option <?= $alimento->getComida() == "seco" ? "selected" : "" ?> >Seco</option>
                        <option <?= $alimento->getComida() == "humedo" ? "selected" : "" ?> >Húmedo</option>
                    </select>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="vencimiento">Fecha de vencimiento:</label>
                    <input type="date" id="vencimiento" name="vencimiento" class="form-control" value="<?= $alimento->getVencimiento() ?>" required>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="precio" class="form-label">Precio</label>
                    <input type="number" name="precio" id="precio" class="form-control" value="<?= $alimento->getPrecio() ?>" required>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="imagen_og" class="form-label">Imagen actual catalogo</label>
                    <img src="../imagenes/productos/<?= $alimento->getImagen() ?>" alt="Imagen del alimento <?= $alimento->getNombre() ?>" class="img-fluid">
                    <input type="hidden" name="imagen_og" id="imagen_og" class="form-control" value="<?= $alimento->getImagen() ?>">
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="imagen" class="form-label">Reemplazar imagen catalogo</label>
                    <input type="file" name="imagen" id="imagen" class="form-control">
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="imagen_og2" class="form-label">Imagen actual detalle</label>
                    <img src="../imagenes/detalle-producto/<?= $alimento->getImagen_individual() ?>" alt="Imagen del alimento <?= $alimento->getNombre() ?>" class="img-fluid">
                    <input type="hidden" name="imagen_og2" id="imagen_og2" class="form-control" value="<?= $alimento->getImagen_individual() ?>">
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="imagen_detalle" class="form-label">Reemplazar imagen detalle</label>
                    <input type="file" name="imagen_detalle" id="imagen_detalle" class="form-control">
                </div>

                <div class="col-12 mb-3">
                        <p>Etiquetas</p>
                        <?PHP foreach ($etiquetas as $etiqueta) { ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="etiquetas[]" value="<?= $etiqueta->getId() ?>" id="etiquetas_<?= $etiqueta->getId() ?>" <?= in_array($etiqueta->getId(), $etiquetaSelec) ? "checked" : "" ?>>
                                <label class="form-check-label" for="etiquetas_<?= $etiqueta->getId() ?>"><?= $etiqueta->getNombre() ?></label>
                            </div>
                        <?PHP } ?>
                </div>
                

                <div class="col-12 mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea name="descripcion" id="descripcion" class="form-control" required><?= $alimento->getDescripcion() ?></textarea>
                </div>

                <div class="col-12 boton-formulario text-center">
                    <button type="submit" class="btn btn-primary text-uppercase fw-bold px-5 py-2">Agregar</button>
                </div>

            </form>
        </div>
</section>