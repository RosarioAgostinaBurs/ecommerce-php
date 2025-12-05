<section class="row justify-content-center px-3 login-admin">
            <div class="col-12"><h2 class="text-uppercase text-center mt-5">Ingresar</h2></div>

            <div class="col-12 col-lg-6">
                <form method="post" action="actions/auth_login.php" class="row">

                    <div class="col-12 mb-3">
                        <div class="form-floating">
                            <input type="text" name="nombre_usuario" id="nombre_usuario" class="form-control" placeholder="Ingrese su nombre de usuario">
                            <label for="nombre_usuario" class="form-label">Nombre de usuario</label>
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <div class="form-floating">
                            <input type="password" name="contrasena" id="contrasena" class="form-control" placeholder="Ingrese la contraseña">
                            <label for="contrasena" class="form-label">Contraseña</label>
                        </div>
                    </div>

                    <div class="col-12 boton-formulario text-center">
                        <button type="submit" class="btn btn-primary text-uppercase fw-bold px-5 py-2">Ingresar</button>
                    </div>

                </form>

                <div class="mt-5"><?PHP echo Alerta::getAlertas(); ?></div>
            </div>

</section>