<?PHP 

$mascotas = Mascota::listadoCompleto();

//echo "<pre>";
//print_r($mascotas);
//echo "</pre>";


?>

<section class="row px-3 admin" id="admin">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5 mb-4">Administración mascotas</h2>
        </div>

        <div class="mt-5 mb-5"><?PHP echo Alerta::getAlertas(); ?></div>

        <div class="col-12">
            <div class="table-responsive">
                <table class="table">

                    <thead>
                        <tr>
                            <th scope="col">Imagen</th>
                            <th scope="col">Mascota</th>
                            <th scope="col">Alimentación recomendada</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?PHP foreach($mascotas as $mascota) { ?>

                            <tr>
                                <td><img src="../imagenes/mascotas/<?= $mascota->getImagen() ?>" alt="Imagen de <?= $mascota->getMascota() ?>" class="rounded img-fluid"></td>
                                <td><?= $mascota->getMascota() ?></td>
                                <td><?= $mascota->getAlimentacion_recomendada() ?></td>
                                <td>
                                    <a href="index.php?sec=edit_mascota&id=<?= $mascota->getId() ?>" type="button" class="btn btn-primary mb-3">Editar</a>
                                    <a href="index.php?sec=delete_mascota&id=<?= $mascota->getId() ?>" type="button" class="btn btn-danger">Eliminar</a>
                                </td>
                            </tr>

                        <?PHP } ?>
                    </tbody>
                </table>
            </div>


            <a href="index.php?sec=add_mascota" class="btn btn-info">Cargar nueva mascota</a>

        </div>
</section>