<?PHP 

$etiquetas = Etiqueta::listado_completo();

?>

<section class="row px-3 admin" id="admin-et">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5 mb-4">Administración etiquetas</h2>
        </div>

        <div class="mt-5 mb-5"><?PHP echo Alerta::getAlertas(); ?></div>

        <div class="col-12">
            <div class="table-responsive">
                <table class="table">

                    <thead>
                        <tr>
                            <th scope="col">Nombre</th>
                            <th scope="col">Composición</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?PHP foreach($etiquetas as $etiqueta) { ?>

                            <tr>
                                <td><?= $etiqueta->getNombre() ?></td>
                                <td><?= $etiqueta->getComposicion() ?></td>
                                <td>
                                    <a href="index.php?sec=edit_etiqueta&id=<?= $etiqueta->getId() ?>" type="button" class="btn btn-primary mb-3">Editar</a>
                                    <a href="index.php?sec=delete_etiqueta&id=<?= $etiqueta->getId() ?>" type="button" class="btn btn-danger">Eliminar</a>
                                </td>
                            </tr>

                        <?PHP } ?>
                    </tbody>
                </table>
            </div>

            <a href="index.php?sec=add_etiqueta" class="btn btn-info">Cargar nueva etiqueta</a>

        </div>
</section>