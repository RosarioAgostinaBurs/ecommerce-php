<section class="row px-3 admin justify-content-center">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5">Agregar una etiqueta</h2>
        </div>

        <div class="col-12 col-lg-10 mt-5">
            <form method="post" action="actions/add_etiqueta_acc.php" class="row">

                <div class="col-12 mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Ingrese el nombre de la etiqueta" required>
                </div>

                <div class="col-12 mb-3">
                    <label for="composicion" class="form-label">Composición de la etiqueta</label>
                    <textarea name="composicion" id="composicion" class="form-control" required></textarea>
                </div>

                <div class="col-12 boton-formulario text-center">
                    <button type="submit" class="btn btn-primary text-uppercase fw-bold px-5 py-2">Agregar</button>
                </div>

            </form>
        </div>
</section>