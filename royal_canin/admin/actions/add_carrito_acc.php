<?PHP 

require_once '../../functions/autoload.php';

$id = $_GET['id'] ?? false;
$cantidad = $_GET['cantidad'] ?? 1;

if($id) {
    Carrito::add_carrito($id, $cantidad);

    header('Location: ../../index.php?sec=carrito');

}

?>