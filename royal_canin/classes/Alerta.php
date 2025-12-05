<?PHP 

class Alerta {

    /**
     * Registra una alerta
     * 
     * @param string $tipo si es danger/warning/succes
     * @param string $mensaje mensaje de la alerta
     */
    public static function addAlerta(string $tipo, string $mensaje) {

        $_SESSION['alertas'][] = ['tipo' => $tipo, 'mensaje' => $mensaje];

    }


    /**
     * Borrar alertas
     */
    public static function clearAlerta() {
        $_SESSION['alertas'] = [];
    }




    /**
     * Devuelve todas las alertas acumuladas y vacía la lista
     * 
     * @return string
     */
    public static function getAlertas() {
        if(!empty($_SESSION['alertas'])) {

            $alertasAcutuales = '';

            foreach ($_SESSION['alertas'] as $alerta) {
                $alertasAcutuales .= self::printAlerta($alerta);
            }

            self::clearAlerta();
            return $alertasAcutuales;

        } else {
            return null;
        }
    }


    private static function printAlerta($alerta): string {
        $html = "<div class='alert alert-{$alerta['tipo']} alert-dismissible fade show' role='alert'>";
        $html .= $alerta['mensaje'];
        $html .= "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>";
        $html .= "</div>";

        return $html;
    }
}

?>