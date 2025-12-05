<?PHP

$usuarioId = $_SESSION['login']['id'] ?? false;
$compras = Compra::comprasUsuario($usuarioId);

?>

<section class="row px-3" id="404">
        <div class="col-12">
            <h2 class="text-uppercase text-center mt-5">Panel de usuario</h2>
        </div>

        <div><?= Alerta::getAlertas(); ?></div>

        <div class="col-12">
            <h3 class="text-uppercase text-center mt-5">Compras</h3>

            <div class="table-responsive">
                <table class="table">

                    <thead>
                        <tr>
                            <th scope="col" class="cols-tabla">Id</th>
                            <th scope="col" class="cols-tabla">Fecha</th>
                            <th scope="col" class="cols-tabla">Detalle</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?PHP foreach($compras as $value) { ?>

                            <tr>
                                <td><?= $value['id'] ?></td>
                                <td><?= $value['fecha'] ?></td>
                                <td><?= $value['detalle'] ?></td>
                            </tr>

                        <?PHP } ?>
                    </tbody>
                </table>
            </div>
        </div>

</section>