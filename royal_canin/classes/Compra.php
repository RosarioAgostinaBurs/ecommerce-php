<?PHP 

class Compra {

    /**
     * Devuelve las compras de un usuario
     * 
     * @param int $usuarioID
     */
    public static function comprasUsuario(int $usuarioID) {

        $conexion = Conexion::getConexion();
        $query = "SELECT compras.id, compras.fecha, GROUP_CONCAT(CONCAT(item_x_compra.cantidad, 'x ' ,alimentos.titulo) SEPARATOR ', ') detalle 
        FROM compras JOIN item_x_compra ON compras.id = item_x_compra.compra_id 
        JOIN alimentos ON item_x_compra.item_id = alimentos.id 
        WHERE compras.id_usuario = ? GROUP BY (compras.id);";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_ASSOC);
        $PDOstatment->execute([$usuarioID]);

        $resultado = $PDOstatment->fetchAll();
        return $resultado ?? [];
    }
}

?>