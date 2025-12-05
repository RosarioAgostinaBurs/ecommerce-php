<?PHP 

class Autenticacion {


    /**
     * Verifica los datos del usuario y si es correcto guarda sus datos en la sesión
     * 
     * @param string $nombre_usuario
     * @param string $contrasena
     * 
     * @return mixed Devuelve el rol del usuario si sus datos son correctos, false si son incorrectos y null si el usuario no se encontro el la bbdd
     */
    public static function login(string $nombre_usuario, string $contrasena) {

        $datosUsuario = Usuario::usuario($nombre_usuario);

        echo "<pre>";
        print_r($datosUsuario);
        echo "</pre>";

        if($datosUsuario) {
            

            if(password_verify($contrasena, $datosUsuario->getContrasena())) {
                

                $datosLogin['nombre_usuario'] = $datosUsuario->getNombre_usuario();
                $datosLogin['nombre_completo'] = $datosUsuario->getNombre_completo();
                $datosLogin['id'] = $datosUsuario->getId();
                $datosLogin['rol'] = $datosUsuario->getRol();

                $_SESSION['login'] = $datosLogin;

                return $datosLogin['rol'];

            } else {
                Alerta::addAlerta('danger', 'La contraseña es incorrecta');
                return false;
            }

        } else {
            Alerta::addAlerta('danger', 'El usuario no se encuentra en la base de datos');
            return null;
        }
    }



    /**
     * Salir de la sesion
     */
    public static function logout() {
        
        if(isset($_SESSION['login'])) {
            unset($_SESSION['login']);
        }
    }




    /**
     * Verificar usuario
     */
    public static function verificar($nivel = 0): bool {

        if(!$nivel) {
            return true;
        }

        if(isset($_SESSION['login'])) {

            if($nivel > 1) {
                if($_SESSION['login']['rol'] == 'admin' or $_SESSION['login']['rol'] == 'superadmin') {
                    return true;
                } else {
                    Alerta::addAlerta("danger", "No tenés permisos para acceder a esta sección");
                    header('Location: index.php?sec=login');
                    return false;
                }
            } else {
                return true;
            }

        } else {
            header("Location: index.php?sec=login");
            return false;
        }
    }
}   

?>