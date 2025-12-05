<?PHP 

class Mascota {

    private $id;
    private $mascota;
    private $alimentacion_recomendada;
    private $imagen;

    
    /**
     * Devuelve el listado de mascotas
     * 
     * @return Mascota[] array de objetos Mascota
     */
    public static function listado(): array {

        $conexion = Conexion::getConexion();
        $query = "SELECT id, mascota FROM mascotas";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOstatment->execute();

        $catalogo = $PDOstatment->fetchAll();
        return $catalogo;

    }

    /**
     * Devuelve los datos de una mascota en particular
     * 
     * @param int $id el id unico del producto a mostrar
     * 
     * @return ?Mascota devuelve un objeto Mascota o null
     */
    public static function mascotaId($id): ?Mascota {

        $conexion = Conexion::getConexion();

       $query = "SELECT * FROM mascotas WHERE id = ?";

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
     * Devuelve el nombre de la mascota con una "s" concatenada al final
     * 
     * @return string Nombre de la mascota en plural
     */
    public function titulo(): string {
        $resultado = $this->getMascota() . "s";

        return $resultado;
    }

    /**
     * Devuelve el listado completo de Mascotas
     * 
     * @return Mascota[] Un array de objetos Mascota
     */
    public static function listadoCompleto(): array {

        $conexion = Conexion::getConexion();

        $query = "SELECT * FROM mascotas";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOstatment->execute();

        $listado = $PDOstatment->fetchAll();

        return $listado;
    }


    /**
     * Inserta una nueva mascota en la base de datos
     * 
     * @param string $mascota La mascota a insertar
     * @param string $alimentacion_recomendada Descripción de la alimentación de la mascota
     * @param string $imagen Ruta a un archivo .jpg o .png
     * 
     */
    public static function add(string $mascota, string $alimentacion_recomendada, string $imagen) {

        $conexion = Conexion::getConexion();

        $query = "INSERT INTO mascotas (mascota, alimentacion_recomendada, imagen) VALUES (:mascota, :alimentacion_recomendada, :imagen)";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([
            'mascota' => $mascota,
            'alimentacion_recomendada' => $alimentacion_recomendada,
            'imagen' => $imagen
        ]);
    }


    /**
     * Edita los datos de una mascota en la base de datos
     * 
     * @param string $mascota La mascota a editar
     * @param string $alimentacion_recomendada Descripción de la alimentación de la mascota
     * @param string $imagen Ruta a un archivo .jpg o .png
     */
    public function edit(string $mascota, string $alimentacion_recomendada, string $imagen) {

        $conexion = Conexion::getConexion();
        $query = "UPDATE mascotas SET mascota = :mascota, alimentacion_recomendada = :alimentacion_recomendada, imagen = :imagen WHERE id = :id";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([
            'mascota' => $mascota,
            'alimentacion_recomendada' => $alimentacion_recomendada,
            'imagen' => $imagen,
            'id' => $this->id
        ]);
    }


    /**
     * Elimina una mascota de la base de datos
     */
    public function delete() {
        $conexion = Conexion::getConexion();

        $query = "DELETE FROM mascotas WHERE id = ?";
        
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
     * Get the value of mascota
     */ 
    public function getMascota()
    {
        return $this->mascota;
    }

    /**
     * Set the value of mascota
     *
     * @return  self
     */ 
    public function setMascota($mascota)
    {
        $this->mascota = $mascota;

        return $this;
    }

    /**
     * Get the value of alimentacion_recomendada
     */ 
    public function getAlimentacion_recomendada()
    {
        return $this->alimentacion_recomendada;
    }

    /**
     * Set the value of alimentacion_recomendada
     *
     * @return  self
     */ 
    public function setAlimentacion_recomendada($alimentacion_recomendada)
    {
        $this->alimentacion_recomendada = $alimentacion_recomendada;

        return $this;
    }

    /**
     * Get the value of imagen
     */ 
    public function getImagen()
    {
        return $this->imagen;
    }

    /**
     * Set the value of imagen
     *
     * @return  self
     */ 
    public function setImagen($imagen)
    {
        $this->imagen = $imagen;

        return $this;
    }
}

?>