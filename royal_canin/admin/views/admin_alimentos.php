<?PHP 

$alimentos = Alimento::catalogo_completo();

//echo "<pre>";
//print_r($);
//echo "</pre>";


?>

<section class="row px-3 admin" id="admin-alimento">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5 mb-4">Administración alimentos</h2>
        </div>

        <div class="mt-5 mb-5"><?PHP echo Alerta::getAlertas(); ?></div>

        <div class="col-12">
            <div class="table-responsive">
                <table class="table">

                    <thead>
                        <tr>
                            <th scope="col">Imagen</th>
                            <th scope="col">Imagen detalle</th>
                            <th scope="col">Mascota</th>
                            <th scope="col">Edad</th>
                            <th scope="col">Etiquetas</th>
                            <th scope="col">Titulo</th>
                            <th scope="col">Peso bolsa</th>
                            <th scope="col">Vencimiento</th>
                            <th scope="col">Tipo de comida</th>
                            <th scope="col">Descripcion</th>
                            <th scope="col">Precio</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?PHP foreach($alimentos as $alimento) { ?>

                            <tr>
                                <td><img src="../imagenes/productos/<?= $alimento->getImagen() ?>" alt="Imagen del alimento <?= $alimento->getNombre() ?> para <?= $alimento->getMascota()->getMascota() ?>" class="rounded img-fluid"></td>
                                <td><img src="../imagenes/detalle-producto/<?= $alimento->getImagen_individual() ?>" alt="Imagen del alimento <?= $alimento->getNombre() ?> para <?= $alimento->getMascota()->getMascota() ?>" class="rounded img-fluid"></td>
                                <td><?= $alimento->getMascota()->getMascota() ?></td>
                                <td><?= $alimento->getEdad()->getEdad() ?></td>
                                <td>
                                    <ul>
                                        <?PHP foreach ($alimento->getEtiquetas() as $value) { ?>
                                            <li><?= $value->getNombre(); ?></li>
                                        <?PHP } ?>
                                    </ul>
                                </td>
                                <td><?= $alimento->getNombre() ?></td>
                                <td><?= $alimento->getPeso_bolsa() ?></td>
                                <td><?= $alimento->getVencimiento() ?></td>
                                <td><?= $alimento->getComida() ?></td>
                                <td><?= $alimento->getDescripcion() ?></td>
                                <td>$<?= $alimento->getPrecio() ?></td>
                                <td>
                                    <a href="index.php?sec=edit_alimento&id=<?= $alimento->getId() ?>" type="button" class="btn btn-primary mb-3">Editar</a>
                                    <a href="index.php?sec=delete_alimento&id=<?= $alimento->getId() ?>" type="button" class="btn btn-danger">Eliminar</a>
                                </td>
                            </tr>

                        <?PHP } ?>
                    </tbody>
                </table>
            </div>

            <a href="index.php?sec=add_alimento" class="btn btn-info">Cargar nuevo alimento</a>

        </div>
</section>