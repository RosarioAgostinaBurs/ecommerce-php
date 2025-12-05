<?PHP 

$id = $_GET['id'] ?? FALSE;
$edad = Edad::edadId($id);


//echo "<pre>";
//print_r($mascota);
//echo "</pre>";

?>

<section class="row px-3 admin justify-content-center">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5">Editar una edad / etapa</h2>
        </div>

        <div class="col-12 col-lg-10 mt-5">
            <form method="post" action="actions/edit_edad_acc.php?id=<?= $edad->getId() ?>" class="row">

                <div class="col-12 mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="text" name="edad" id="edad" class="form-control" value="<?= $edad->getEdad() ?>" required>
                </div>

                <div class="col-12 mb-3">
                    <label for="rango" class="form-label">Rango</label>
                    <input type="text" name="rango" id="rango" class="form-control" value="<?= $edad->getRango() ?>" required>
                    <div class="form-text">En años o meses</div>
                </div>

                <div class="col-12 mb-3">
                    <label for="descripcion" class="form-label">Descripción sobre la etapa</label>
                    <textarea name="descripcion" id="descripcion" class="form-control" required><?= $edad->getDescripcion() ?></textarea>
                </div>

                <div class="col-12 boton-formulario text-center">
                    <button type="submit" class="btn btn-primary text-uppercase fw-bold px-5 py-2">Editar</button>
                </div>

            </form>
        </div>
</section>