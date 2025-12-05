<?PHP 

class Vista {
    private $id;
    private $nombre;
    private $titulo;
    private $activa;
    private $restringida;

    /**
    * Valida el identificador de una vista y devuelvo un objeto con todos sus datos
    * 
    * @param ?string $identificador El identificador de la vista o null
    * 
    * @return Vista devuelve el objeto vista
    */
    public static function validar_vista(?string $identificador): Vista {

        $conexion = Conexion::getConexion();
        
        $query = "SELECT * FROM vistas WHERE nombre = ?";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOstatment->execute([$identificador]);

        $vista = $PDOstatment->fetch();

        if($vista) {

            if($vista->getActiva()) {
                
                $resultado = $vista;

            } else {

                $vistaNo = new self();

                $vistaNo->nombre = 'no_disponible';
                $vistaNo->titulo = 'Página no disponible';

                $resultado = $vistaNo;
            }

        } else {

            $vista404 = new self();

            $vista404->nombre = '404';
            $vista404->titulo = 'Página no encontrada';

            $resultado = $vista404;
        }

        return $resultado;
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
     * Get the value of titulo
     */ 
    public function getTitulo()
    {
        return $this->titulo;
    }

    /**
     * Set the value of titulo
     *
     * @return  self
     */ 
    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;

        return $this;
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
     * Get the value of activa
     */ 
    public function getActiva()
    {
        return $this->activa;
    }

    /**
     * Set the value of activa
     *
     * @return  self
     */ 
    public function setActiva($activa)
    {
        $this->activa = $activa;

        return $this;
    }

    /**
     * Get the value of restringida
     */ 
    public function getRestringida()
    {
        return $this->restringida;
    }

    /**
     * Set the value of restringida
     *
     * @return  self
     */ 
    public function setRestringida($restringida)
    {
        $this->restringida = $restringida;

        return $this;
    }
}

?>