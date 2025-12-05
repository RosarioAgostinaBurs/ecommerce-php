<?PHP 

class Imagen {
    
    public static function subir_img(string $directorio, array $datosImg) {

        $nombreOriginal = explode(".", $datosImg['name']);
        $extension = end($nombreOriginal);

        $nuevoNombre = time() . ".$extension";

        $moverArchivo = move_uploaded_file($datosImg['tmp_name'], "$directorio/$nuevoNombre");

        if(!$moverArchivo) {
            throw new Exception("No se pudo subir la imagen :(");
        } else {
            return $nuevoNombre;
        }
    }


    public static function borrar_img($archivo): bool {
        
        if(file_exists($archivo)) {

            $borrar = unlink($archivo);

            if(!$borrar) {
                throw new Exception('No se pudo eliminar la imagen');
            } else {
                return true;
            }
        } else {
            return false;
        }
    }


}

?>