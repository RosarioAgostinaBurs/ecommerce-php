<?PHP

require_once '../../functions/autoload.php';

$items = Carrito::get_carrito();

$datosUsuario = $_SESSION['login']['id'] ?? false;

try {
    if($datosUsuario) {

        $datosCompra = [
            'id_usuario' => $datosUsuario,
            'fecha' => date("Y-m-d"),
            'total' => Carrito::total_carrito()
        ];

        $detalleCompra = [];
        foreach ($items as $key => $value){
            $detalleCompra[$key] = $value['cantidad'];
        }

        Checkout::insertCheckout($datosCompra, $detalleCompra);
        Carrito::vaciar_carrito();
        Alerta::addAlerta('success', 'Su compra se realizó con éxito');

    } else {
        Alerta::addAlerta('warning', 'Su sesión expiro porfavor ingresa nuevamente');
        header('location: ../../index.php?sec=login');
    }

} catch (Exception $e) {
    Alerta::addAlerta('danger', "No se pudo finalizar la compra");
}
header('location: ../../index.php?sec=panel_usuario');

?>