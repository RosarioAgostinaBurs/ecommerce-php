<section class="row contacto justify-content-center px-3" id="contacto">
            <div class="col-12"><h2 class="text-uppercase text-center mt-5">Contacto</h2></div>

            <div class="col-12">
                <p class="text-center">Dejanos tus datos de contacto para recibir promociones exclusivas y enterarte de todas las novedades</p>
            </div>

            <div class="col-12 col-lg-10">
                <form method="post" action="views/datos_formulario.php" class="row">

                    <div class="col-12 col-md-6 mb-3">
                        <div class="form-floating">
                            <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Ingrese su nombre">
                            <label for="nombre" class="form-label">Nombre</label>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 mb-3">
                        <div class="form-floating">
                            <input type="email" name="email" id="email" class="form-control" placeholder="Ingrese su email">
                            <label for="email" class="form-label">Email</label>
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <div class="form-floating">
                            <input type="tel" name="telefono" id="telefono" class="form-control" placeholder="Ingrese su telefono">
                            <label for="telefono" class="form-label">Teléfono</label>
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <label for="comentario" class="form-label">Comentario</label>
                        <textarea name="comentario" id="comentario" class="form-control"></textarea>
                    </div>

                    <div class="col-12 boton-formulario text-center">
                        <button type="submit" class="btn btn-primary text-uppercase fw-bold px-5 py-2">Enviar</button>
                    </div>

                </form>
            </div>

</section>