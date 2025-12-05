<?PHP 

require_once '../../functions/autoload.php';

$id = $_GET['id'] ?? false;

if($id) {
    Carrito::remove_carrito($id);

    header('Location: ../../index.php?sec=carrito');
}

?>