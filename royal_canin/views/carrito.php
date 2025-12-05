<?PHP 

$productos = Carrito::get_carrito();

?>

<section class="row px-3" id="carrito">
    <div class="col-12">
        <h2 class="text-uppercase text-center mt-5 mb-5">Carrito de compra</h2>
    </div>

    <div class="col-12">

        <?PHP if(count($productos)) { ?>

        <form action="admin/actions/update_carrito_acc.php" method="post">
            <div class="table-responsive">
                <table class="table">

                    <thead>
                        <tr>
                            <th scope="col" class="cols-tabla">Porducto</th>
                            <th scope="col" class="cols-tabla">Cantidad</th>
                            <th scope="col" class="cols-tabla">Precio</th>
                            <th scope="col" class="cols-tabla">Subtotal</th>
                            <th scope="col" class="cols-tabla">Eliminar</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?PHP foreach($productos as $id => $producto) { ?>

                            <tr>
                                <td class="columna-p">
                                    <img src="imagenes/detalle-producto/<?= $producto['portada'] ?>" alt="Imagen de <?= $producto['producto'] ?>" class="rounded">
                                    <h3><?= $producto['producto'] ?></h3>
                                </td>

                                <td class="contenido">
                                    <label for="cantidad<?= $id ?>" class="visually-hidden">Cantidad</label>
                                    <input type="number" class="form-control" value="<?= $producto['cantidad'] ?>" id="cantidad<?= $id ?>" name="cantidad[<?= $id ?>]">
                                </td>

                                <td class="contenido">$<?= number_format($producto['precio'], 2, ",", ".") ?></td>
                                <td class="contenido">$<?= number_format($producto['cantidad'] * $producto['precio'], 2, ",", ".") ?></td>
                                <td class="contenido"><a href="admin/actions/remove_carrito_acc.php?id=<?= $id ?>" type="button" class="btn btn-danger">Eliminar</a></td>
                            </tr>

                        <?PHP } ?>
                    </tbody>
                </table>
            </div>

            <div class="total d-flex justify-content-end text-center">
                <p>Total: <span>$<?= number_format(Carrito::total_carrito(), 2, ",", ".") ?></span></p>
            </div>

            <div class="d-flex justify-content-between">
                <a href="index.php?sec=catalogo_completo" role="button" class="btn btn-danger seguir">< Seguir comprando</a>
                <input type="submit" value="Actualizar cantidades" class="btn btn-warning">
            </div>
            
            <div class="d-flex justify-content-end mt-4">
                <a href="admin/actions/vaciar_carrito_acc.php" role="button" class="btn btn-danger vaciar">Vaciar carrito</a>
            </div>

            <div class="d-flex justify-content-center mt-4">
                <a href="index.php?sec=finalizar_compra" role="button" class="btn btn-danger finalizar">Finalizar compra</a>
            </div>

        </form>

        <?PHP } else { ?>
            <p class="h5 text-center mt-5 fw-bold">Su carrito esta vacío</p>
        <?PHP } ?>

    </div>

</section>