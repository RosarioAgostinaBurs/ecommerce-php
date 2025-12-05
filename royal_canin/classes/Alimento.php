<?PHP 

class Alimento {
    
    private $id;
    private Mascota $mascota;
    private Edad $edad;
    private array $etiquetas;
    private $titulo;
    private $peso_bolsa;
    private $vencimiento;
    private $tipo_comida;
    private $descripcion;
    private $imagen;
    private $imagen_detalle;
    private $precio;
    
    private static $valoresBD = ['id', 'titulo', 'peso_bolsa', 'vencimiento', 'tipo_comida', 'descripcion', 'imagen', 'imagen_detalle', 'precio'];



    /**
     * Devuelve una instancia del objeto Alimento con todas sus propiedades configuradas
     * 
     * @return Alimento
     */
    public static function crearAlimento($datos): Alimento {

        $alimento = new self();

        foreach(self::$valoresBD as $valor) {
            $alimento->{$valor} = $datos[$valor];
        }

        $alimento->mascota = Mascota::mascotaId($datos['mascota_id']);
        $alimento->edad = Edad::edadId($datos['edad_id']);

        $etiquetasIDS = !empty($datos['etiquetas']) ? explode(",", $datos['etiquetas']) : [];

        $etiquetas = [];

        foreach ($etiquetasIDS as $eId) {
            $etiquetas[] = Etiqueta::etiquetaId($eId);
        }

        $alimento->etiquetas = $etiquetas;

        return $alimento;

    }



    /**
     * Devuelve el catalogo completo
     * 
     * @return Alimento[] Un array de objetos Alimento
     */
    public static function catalogo_completo(): array {

        $conexion = Conexion::getConexion();

        $query = "SELECT alimentos.*, GROUP_CONCAT(exa.etiqueta_id) AS etiquetas FROM alimentos LEFT JOIN etiquetas_x_alimento AS exa ON alimentos.id = exa.alimento_id GROUP BY alimentos.id";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_ASSOC);
        $PDOstatment->execute();

        $catalogo = [];

        while ($resultado = $PDOstatment->fetch()){
            $catalogo[] = self::crearAlimento($resultado);
        }

        return $catalogo;

    }


    /**
     * Devuelve el catalogo de la mascota seleccionada
     * 
     * @param string $mascota Un string con el tipo de mascota a buscar
     * 
     * @return Alimento[] Un array lleno de instancias de objetos Alimento
     */
    public static function catalogo_mascota_selec(string $mascota): array {

        $conexion = Conexion::getConexion();
        $query = "SELECT alimentos.*, mascotas.mascota
        FROM alimentos
        LEFT JOIN mascotas ON alimentos.mascota_id = mascotas.id
        WHERE mascotas.id = ?";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_ASSOC);
        $PDOstatment->execute([$mascota]);

        $catalogo = [];

        while ($resultado = $PDOstatment->fetch()) {
            $catalogo[] = self::crearAlimento($resultado);
        }

        return $catalogo;
    }


    /**
     * Devuelve el catalogo del tipo de alimento seleccionado
     * 
     * @param string $alimento Un string con el tipo de alimento solicitado
     * 
     * @return Alimento[] Un array lleno de instancias de objetos ALimento
     */
    public static function catalogo_alimento_selec(string $alimento): array {
        $conexion = Conexion::getConexion();
        $query = "SELECT alimentos.*, edades.edad
        FROM alimentos
        LEFT JOIN edades ON alimentos.edad_id = edades.id
        WHERE edades.id = ?";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_ASSOC);
        $PDOstatment->execute([$alimento]);

        $catalogo = [];

        while ($resultado = $PDOstatment->fetch()) {
            $catalogo[] = self::crearAlimento($resultado);
        }

        return $catalogo;
    }


    /**
     * Devuelve los datos de un producto en particular
     * 
     * @param int $id el id unico del producto a mostrar
     * 
     * @return ?Alimento devuelve un objeto Alimento o null
     */
    public static function producto_id(int $productoId): ?Alimento {
       $conexion = Conexion::getConexion();

       $query = "SELECT alimentos.*, GROUP_CONCAT(exa.etiqueta_id) AS etiquetas
                FROM alimentos
                LEFT JOIN etiquetas_x_alimento AS exa ON alimentos.id = exa.alimento_id
                WHERE alimentos.id = ?
                GROUP BY alimentos.id";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->setFetchMode(PDO::FETCH_ASSOC);
        $PDOstatment->execute([$productoId]);

        $resultado = self::crearAlimento($PDOstatment->fetch());

        return $resultado ?? null;

    }



    /**
     * Inserta un nuevo Alimento a la bbdd
     * 
     * @param string $mascota
     * @param string $edad
     * @param string $titulo
     * @param string $peso_bolsa
     * @param string $vencimiento
     * @param string $tipo_comida
     * @param string $descripcion
     * @param string $imagen .png
     * @param string $imagen_detalle
     * @param float $precio
     */
    public static function add($mascota_id, $edad_id, $titulo, $peso_bolsa, $vencimiento, $tipo_comida, $descripcion, $imagen, $imagen_detalle, $precio): int {
        
        $conexion = Conexion::getConexion();

        $query = "INSERT INTO alimentos (mascota_id, edad_id, titulo, peso_bolsa, vencimiento, tipo_comida, descripcion, imagen, imagen_detalle, precio) VALUES (:mascota_id, :edad_id, :titulo, :peso_bolsa, :vencimiento, :tipo_comida, :descripcion, :imagen, :imagen_detalle, :precio)";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([
            'mascota_id' => $mascota_id,
            'edad_id' => $edad_id,
            'titulo' => $titulo,
            'peso_bolsa' => $peso_bolsa,
            'vencimiento' => $vencimiento,
            'tipo_comida' => $tipo_comida,
            'descripcion' => $descripcion,
            'imagen' => $imagen,
            'imagen_detalle' => $imagen_detalle,
            'precio' => $precio
        ]);

        return $conexion->lastInsertId();
    }


    /**
     * Crea un vínculo entre un alimento y una etiqueta
     * 
     * @param int $alimentoId
     * @param int $etiquetaId
     */
    public static function add_etiqueta(int $alimentoId, int $etiquetaId) {
        $conexion = Conexion::getConexion();

        $query = "INSERT INTO etiquetas_x_alimento VALUES (NULL, :alimentoId, :etiquetaId)";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([
            'alimentoId' => $alimentoId,
            'etiquetaId' => $etiquetaId
        ]);

    }


    /**
     * Vacia el listado de etiquetas
     */
    public function eliminarEtiquetas() {
        $conexion = Conexion::getConexion();

        $query = "DELETE FROM etiquetas_x_alimento WHERE alimento_id = :alimento_id";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([
            'alimento_id' => $this->id
        ]);
    }


    /**
     * Elimina un alimento de la base de datos
     */
    public function delete() {
        $conexion = Conexion::getConexion();

        $query = "DELETE FROM alimentos WHERE id = ?";
        
        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([$this->id]);
    }


    public function edit($mascota_id, $edad_id, $titulo, $peso_bolsa, $vencimiento, $tipo_comida, $descripcion, $imagen, $imagen_detalle, $precio) {
        $conexion = Conexion::getConexion();

        $query = "UPDATE alimentos SET 
        mascota_id = :mascota_id,
        edad_id = :edad_id,
        titulo = :titulo,
        peso_bolsa = :peso_bolsa,
        vencimiento = :vencimiento,
        tipo_comida = :tipo_comida,
        descripcion = :descripcion,
        imagen = :imagen,
        imagen_detalle = :imagen_detalle,
        precio = :precio
        WHERE id = :id";

        $PDOstatment = $conexion->prepare($query);
        $PDOstatment->execute([
            'mascota_id' => $mascota_id,
            'edad_id' => $edad_id,
            'titulo' => $titulo,
            'peso_bolsa' => $peso_bolsa,
            'vencimiento' => $vencimiento,
            'tipo_comida' => $tipo_comida,
            'descripcion' => $descripcion,
            'imagen' => $imagen,
            'imagen_detalle' => $imagen_detalle,
            'precio' => $precio,
            'id' => $this->id
        ]);
    }

    /**
    * Devuelve el precio de la unidad, formateado correctamente
    */
    public function precio_formateado(): string
    {
        return "$" . number_format($this->precio, 2, ",", ".");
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
     * Get the value of nombre
     */ 
    public function getNombre()
    {
        return $this->titulo;
    }

    /**
     * Set the value of nombre
     *
     * @return  self
     */ 
    public function setNombre($nombre)
    {
        $this->titulo = $nombre;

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

    /**
     * Get the value of comida
     */ 
    public function getComida()
    {
        return $this->tipo_comida;
    }

    /**
     * Set the value of comida
     *
     * @return  self
     */ 
    public function setComida($comida)
    {
        $this->tipo_comida = $comida;

        return $this;
    }

    /**
     * Get the value of peso_bolsa
     */ 
    public function getPeso_bolsa()
    {
        return $this->peso_bolsa;
    }

    /**
     * Set the value of peso_bolsa
     *
     * @return  self
     */ 
    public function setPeso_bolsa($peso_bolsa)
    {
        $this->peso_bolsa = $peso_bolsa;

        return $this;
    }


    /**
     * Get the value of precio
     */ 
    public function getPrecio()
    {
        return $this->precio;
    }

    /**
     * Set the value of precio
     *
     * @return  self
     */ 
    public function setPrecio($precio)
    {
        $this->precio = $precio;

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

    /**
     * Get the value of imagen_individual
     */ 
    public function getImagen_individual()
    {
        return $this->imagen_detalle;
    }

    /**
     * Set the value of imagen_individual
     *
     * @return  self
     */ 
    public function setImagen_individual($imagen_individual)
    {
        $this->imagen_detalle = $imagen_individual;

        return $this;
    }

    /**
     * Get the value of vencimiento
     */ 
    public function getVencimiento()
    {
        return $this->vencimiento;
    }

    /**
     * Set the value of vencimiento
     *
     * @return  self
     */ 
    public function setVencimiento($vencimiento)
    {
        $this->vencimiento = $vencimiento;

        return $this;
    }

    /**
     * Get the value of etiquetas
     * 
     * @return Etiqueta[] array de objetos Etiqueta
     */ 
    public function getEtiquetas()
    {
        return $this->etiquetas;
    }

    /**
     * Set the value of etiquetas
     *
     * @return  self
     */ 
    public function setEtiquetas($etiquetas)
    {
        $this->etiquetas = $etiquetas;

        return $this;
    }


    /**
     * Devuelve un array con ids de las etiquetas
     */
    public function getEtiquetas_ids(): array {

        $resultado = [];

        foreach ($this->etiquetas as $value) {
            $resultado[] = intval($value->getId());
        }

        return $resultado;
    }
}

?>