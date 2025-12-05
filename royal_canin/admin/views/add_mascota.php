<section class="row px-3 admin justify-content-center">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5">Agregar mascota</h2>
        </div>

        <div class="col-12 col-lg-10 mt-5">
            <form method="post" action="actions/add_mascota_acc.php" class="row" enctype="multipart/form-data">

                <div class="col-12 col-md-6 mb-3">
                    <label for="mascota" class="form-label">Masocta</label>
                    <input type="text" name="mascota" id="mascota" class="form-control" placeholder="Ingrese el nombre de la mascota" required>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="imagen" class="form-label">Imagen</label>
                    <input type="file" name="imagen" id="imagen" class="form-control" required>
                </div>

                <div class="col-12 mb-3">
                    <label for="alimentacion_recomendada" class="form-label">Alimentacion recomendada</label>
                    <textarea name="alimentacion_recomendada" id="alimentacion_recomendada" class="form-control" required></textarea>
                </div>

                <div class="col-12 boton-formulario text-center">
                    <button type="submit" class="btn btn-primary text-uppercase fw-bold px-5 py-2">Agregar</button>
                </div>

            </form>
        </div>
</section>