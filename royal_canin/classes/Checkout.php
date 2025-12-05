<?PHP 

class Checkout {

    /**
     * Agrega los datos de una compra a la base de datos
     * 
     * @param array $datosCompra
     * @param array $productosCompra
     */
    public static function insertCheckout(array $datosCompra, array $productosCompra) {

        $conexion = Conexion::getConexion();
        $query = "INSERT INTO compras VALUES (NULL, :id_usuario, :fecha, :total)";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([
            "id_usuario" => $datosCompra['id_usuario'], 
            "fecha" => $datosCompra['fecha'], 
            "total" => $datosCompra['total']
        ]);

        $insertarId = $conexion->lastInsertId();

        foreach ($productosCompra as $key => $value) {
            $query = "INSERT INTO item_x_compra VALUES (NULL, :compra_id, :alimento_id, :cantidad)";
            
            $PDOstatment = $conexion->prepare($query);
            $PDOstatment->execute([
                "compra_id" => $insertarId, 
                "alimento_id" => $key, 
                "cantidad" => $value
                ]);
        }


    }
}

?>