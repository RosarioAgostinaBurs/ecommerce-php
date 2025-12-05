<?PHP 

$id = $_GET['id'] ?? FALSE;
$etiqueta = Etiqueta::etiquetaId($id);


//echo "<pre>";
//print_r($mascota);
//echo "</pre>";

?>

<section class="row px-3 admin justify-content-center">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5">Editar una etiqueta</h2>
        </div>

        <div class="col-12 col-lg-10 mt-5">
            <form method="post" action="actions/edit_etiqueta_acc.php?id=<?= $etiqueta->getId() ?>" class="row">

                <div class="col-12 mb-3">
                    <label for="nombre" class="form-label">Nombre de la etiqueta</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" value="<?= $etiqueta->getNombre() ?>" required>
                </div>

                <div class="col-12 mb-3">
                    <label for="composicion" class="form-label">Composición de la etiqueta</label>
                    <textarea name="composicion" id="composicion" class="form-control" required><?= $etiqueta->getComposicion() ?></textarea>
                </div>

                <div class="col-12 boton-formulario text-center">
                    <button type="submit" class="btn btn-primary text-uppercase fw-bold px-5 py-2">Editar</button>
                </div>

            </form>
        </div>
</section>