<?PHP 

class Carrito {

    /**
     * Agregar un producto al carrito de compras
     * 
     * @param int $productoId id del producto a agregar
     * @param int $cantidad cantidad del producto a agregar
     */
    public static function add_carrito(int $productoId, int $cantidad) {

        $datosProd = Alimento::producto_id($productoId);

        if($datosProd) {
            $_SESSION['carrito'][$productoId] = [
                "producto" => $datosProd->getNombre(),
                "portada" => $datosProd->getImagen_individual(),
                "precio" => $datosProd->getPrecio(),
                "cantidad" => $cantidad
            ];
        }
    }


    /**
     * Devuelve el contido actual del carrito de compras
     */
    public static function get_carrito(): array {

        if(!empty($_SESSION['carrito'])) {
            return $_SESSION['carrito'];
        } else {
            return [];
        }
    }


    /**
     * Devuelve el total del carrito
     */
    public static function total_carrito():float {

        $total = 0;
        
        if(!empty($_SESSION['carrito'])) {
            foreach ($_SESSION['carrito'] as $item) {
                $total += $item['precio'] * $item['cantidad'];
            }
        }

        return $total;
    }


    /**
     * Elimina un producto del carrito de comrpas
     * 
     * @param int $productoId el id del producto a eliminar
     */
    public static function remove_carrito(int $productoId) {

        if(isset($_SESSION['carrito'][$productoId])) {
            unset($_SESSION['carrito'][$productoId]);
        }
    }


    /**
     * Actuliza las cantidades de los productos
     * 
     * @param array $cantidades array asociativo con las cantidades de cada producto
     */
    public static function actualizar_cantidades(array $cantidades) {

        foreach ($cantidades as $id => $cantidad) {
            if(isset($_SESSION['carrito'][$id])) {
                $_SESSION['carrito'][$id]['cantidad'] = $cantidad;
            }
        }
    }


    /**
     * Vaciar carrito entero
     */
    public static function vaciar_carrito() {
        
        $_SESSION['carrito'] = [];
    }
}

?>