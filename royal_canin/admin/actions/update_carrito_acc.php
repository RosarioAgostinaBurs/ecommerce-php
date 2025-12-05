<?PHP 

require_once '../../functions/autoload.php';

$datosForm = $_POST;

echo "<pre>";
print_r($datosForm);
echo "</pre>";

if(!empty($datosForm)) {
    
    Carrito::actualizar_cantidades($datosForm['cantidad']);
    header('Location: ../../index.php?sec=carrito');
}

?>