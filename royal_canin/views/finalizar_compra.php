<?PHP 

$productos = Carrito::get_carrito();

?>

<section class="row px-3" id="finalizar_compra">
        <div class="col-12 mb-4">
            <h2 class="text-uppercase text-center mt-5">Finalizar compra</h2>
            <p class="h4 text-uppercase text-center">Usuario: <?= $datosUsuario['nombre_completo'] ?? "" ?></p>
        </div>

        <div class="col-12">

            <form action="admin/actions/update_carrito_acc.php" method="post">
                <div class="table-responsive">
                    <table class="table">

                        <thead>
                            <tr>
                                <th scope="col" class="cols-tabla">Productos</th>
                                <th scope="col" class="cols-tabla">Cantidad</th>
                                <th scope="col" class="cols-tabla">Precio</th>
                                <th scope="col" class="cols-tabla">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?PHP foreach($productos as $id => $producto) { ?>

                                <tr>
                                    <td class="contenido"><p class="mb-0"><?= $producto['producto'] ?></p></td>
                                    <td class="contenido"><?= $producto['cantidad'] ?></td>
                                    <td class="contenido">$<?= number_format($producto['precio'], 2, ",", ".") ?></td>
                                    <td class="contenido">$<?= number_format($producto['cantidad'] * $producto['precio'], 2, ",", ".") ?></td>
                                </tr>

                            <?PHP } ?>
                        </tbody>
                    </table>
                </div>

                <div class="total d-flex justify-content-end text-center">
                    <p>Total: <span>$<?= number_format(Carrito::total_carrito(), 2, ",", ".") ?></span></p>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    <a href="admin/actions/checkuot_acc.php" role="button" class="btn btn-danger finalizar">Pagar</a>
                </div>

            </form>
        </div>

</section>