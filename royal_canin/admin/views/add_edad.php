<section class="row px-3 admin justify-content-center">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5">Agregar una edad</h2>
        </div>

        <div class="col-12 col-lg-10 mt-5">
            <form method="post" action="actions/add_edad_acc.php" class="row">

                <div class="col-12 col-md-6 mb-3">
                    <label for="edad" class="form-label">Edad</label>
                    <input type="text" name="edad" id="edad" class="form-control" placeholder="Ingrese la etapa/edad de la mascota" required>
                </div>

                <div class="col-12 col-md-6 mb-3">
                    <label for="rango" class="form-label">Rango</label>
                    <input type="text" name="rango" id="rango" class="form-control" placeholder="Rango de edad que abarca la etapa" required>
                    <div class="form-text">En años o meses</div>
                </div>

                <div class="col-12 mb-3">
                    <label for="descripcion" class="form-label">Descripción sobre la etapa</label>
                    <textarea name="descripcion" id="descripcion" class="form-control" required></textarea>
                </div>

                <div class="col-12 boton-formulario text-center">
                    <button type="submit" class="btn btn-primary text-uppercase fw-bold px-5 py-2">Agregar</button>
                </div>

            </form>
        </div>
</section>