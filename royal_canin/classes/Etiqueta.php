<?PHP 

class Etiqueta {
    private $id;
    private $nombre;
    private $composicion;



    /**
     * Devuelve el id de la etiqueta
     * 
     * @param int $id el id unico del producto a mostrar
     * 
     * @return ?Etiqueta devuelve un objeto Etiqueta o null
     */
    public static function etiquetaId($id): ?Etiqueta {

        $conexion = Conexion::getConexion();

       $query = "SELECT * FROM etiquetas WHERE id = ?";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOstatment->execute([$id]);

        $catalogo = $PDOstatment->fetch();

        return $catalogo ?? null;

    } 


    /**
     * Devuelve el listado completo de las etiquetas
     * 
     * @return Etiqueta[] Un array de objetos Etiqueta
     */
    public static function listado_completo(): array
    {
        $conexion = Conexion::getConexion();
        $query = "SELECT * FROM etiquetas";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOstatment->execute();

        $catalogo = $PDOstatment->fetchAll();
        return $catalogo;
    }


    /**
     * Inserta una nueva etiqueta en la base de datos
     * 
     * @param string $nombre El nombre de la etiqueta a insertar
     * @param string $composicion La composición de la etiqueta
     * 
     */
    public static function add(string $nombre, string $composicion) {

        $conexion = Conexion::getConexion();

        $query = "INSERT INTO etiquetas (nombre, composicion) VALUES (:nombre, :composicion)";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([
            'nombre' => $nombre,
            'composicion' => $composicion
        ]);
    }


    /**
     * Edita los datos de una etiqueta en la base de datos
     * 
     * @param string $nombre El nombre a editar
     * @param string $composicion La composición a editar
     */
    public function edit(string $nombre, string $composicion) {

        $conexion = Conexion::getConexion();
        $query = "UPDATE etiquetas SET nombre = :nombre, composicion = :composicion WHERE id = :id";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([
            'nombre' => $nombre,
            'composicion' => $composicion,
            'id' => $this->id
        ]);
    }



    /**
     * Elimina una etiqueta de la base de datos
     */
    public function delete() {
        $conexion = Conexion::getConexion();

        $query = "DELETE FROM etiquetas WHERE id = ?";
        
        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([$this->id]);
    }


    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @return  self
     */ 
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of nombre
     */ 
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * Set the value of nombre
     *
     * @return  self
     */ 
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;

        return $this;
    }

    /**
     * Get the value of composicion
     */ 
    public function getComposicion()
    {
        return $this->composicion;
    }

    /**
     * Set the value of composicion
     *
     * @return  self
     */ 
    public function setComposicion($composicion)
    {
        $this->composicion = $composicion;

        return $this;
    }
}

?>