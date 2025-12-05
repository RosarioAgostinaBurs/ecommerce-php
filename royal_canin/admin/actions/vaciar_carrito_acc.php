<?PHP 

require_once '../../functions/autoload.php';

Carrito::vaciar_carrito();

header('Location: ../../index.php?sec=carrito');

?>