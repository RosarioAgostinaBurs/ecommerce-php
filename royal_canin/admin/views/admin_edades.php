<?PHP 

$edades = Edad::listadoCompleto();

?>

<section class="row px-3 admin" id="admin">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5 mb-4">Administración edades</h2>
        </div>

        <div class="mt-5 mb-5"><?PHP echo Alerta::getAlertas(); ?></div>

        <div class="col-12">
            <div class="table-responsive">
                <table class="table">

                    <thead>
                        <tr>
                            <th scope="col">Edad</th>
                            <th scope="col">Rango</th>
                            <th scope="col">Descripción</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?PHP foreach($edades as $edad) { ?>

                            <tr>
                                <td><?= $edad->getEdad() ?></td>
                                <td><?= $edad->getRango() ?></td>
                                <td><?= $edad->getDescripcion() ?></td>
                                <td>
                                    <a href="index.php?sec=edit_edad&id=<?= $edad->getId() ?>" type="button" class="btn btn-primary mb-3">Editar</a>
                                    <a href="index.php?sec=delete_edad&id=<?= $edad->getId() ?>" type="button" class="btn btn-danger">Eliminar</a>
                                </td>
                            </tr>

                        <?PHP } ?>
                    </tbody>
                </table>
            </div>

            <a href="index.php?sec=add_edad" class="btn btn-info">Cargar nueva edad</a>

        </div>
</section>