<?PHP 

class Edad {

    private $id;
    private $edad;
    private $rango;
    private $descripcion;


    /**
     * Devuelve el listado de edades
     * 
     * @return Edad[] array de objetos Edad
     */
    public static function listadoEdad(): array {

        $conexion = Conexion::getConexion();
        $query = "SELECT id, edad FROM edades";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOstatment->execute();

        $catalogo = $PDOstatment->fetchAll();
        return $catalogo;

    }


    /**
     * Devuelve el listado completo de Edad
     * 
     * @return Edad[] Un array de objetos Edad
     */
    public static function listadoCompleto(): array {

        $conexion = Conexion::getConexion();

        $query = "SELECT * FROM edades";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOstatment->execute();

        $listado = $PDOstatment->fetchAll();

        return $listado;
    }



    /**
     * Inserta una nueva edad en la base de datos
     * 
     * @param string $edad La edad a insertar
     * @param string $rango El rango que abarca la edad
     * @param string $descripcion La descripción sobre la etapa
     * 
     */
    public static function add(string $edad, string $rango, string $descripcion) {

        $conexion = Conexion::getConexion();

        $query = "INSERT INTO edades (edad, rango, descripcion) VALUES (:edad, :rango, :descripcion)";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([
            'edad' => $edad,
            'rango' => $rango,
            'descripcion' => $descripcion
        ]);
    }


    /**
     * Edita los datos de una edad en la base de datos
     * 
     * @param string $edad La edad a editar
     * @param string $rango El rango que abarca la edad
     * @param string $descripcion La descripción sobre la etapa
     */
    public function edit(string $edad, string $rango, string $descripcion) {

        $conexion = Conexion::getConexion();
        $query = "UPDATE edades SET edad = :edad, rango = :rango, descripcion = :descripcion WHERE id = :id";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([
            'edad' => $edad,
            'rango' => $rango,
            'descripcion' => $descripcion,
            'id' => $this->id
        ]);
    }


    /**
     * Elimina una edad de la base de datos
     */
    public function delete() {
        $conexion = Conexion::getConexion();

        $query = "DELETE FROM edades WHERE id = ?";
        
        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([$this->id]);
    }


    /**
     * Devuelve los datos de una edad en particular
     * 
     * @param int $id el id unico del producto a mostrar
     * 
     * @return ?Edad devuelve un objeto Edad o null
     */
    public static function edadId($id): ?Edad {

        $conexion = Conexion::getConexion();

       $query = "SELECT * FROM edades WHERE id = ?";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOstatment->execute([$id]);

        $catalogo = $PDOstatment->fetch();

        if ($catalogo === false) {
            return null;
        }

        return $catalogo;

    } 

    /**
     * Devuelve el nombre de la etapa de vida con una "s" concatenada al final, mas el rango de edad de esa etapa
     * 
     * @return string Nombre de la etapa en plural mán rango
     */
    public function tituloE(): string {
        $resultado = $this->getEdad() . "s" . " <span>" . $this->getRango() . "</span>";

        return $resultado;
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
     * Get the value of edad
     */ 
    public function getEdad()
    {
        return $this->edad;
    }

    /**
     * Set the value of edad
     *
     * @return  self
     */ 
    public function setEdad($edad)
    {
        $this->edad = $edad;

        return $this;
    }

    /**
     * Get the value of rango
     */ 
    public function getRango()
    {
        return $this->rango;
    }

    /**
     * Set the value of rango
     *
     * @return  self
     */ 
    public function setRango($rango)
    {
        $this->rango = $rango;

        return $this;
    }

    /**
     * Get the value of descripcion
     */ 
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * Set the value of descripcion
     *
     * @return  self
     */ 
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;

        return $this;
    }
}

?>