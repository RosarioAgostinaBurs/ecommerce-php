<?PHP 

require_once '../../functions/autoload.php';
$admin = $_GET['admin'] ?? 0;

Autenticacion::logout();

if($admin) {
    header('Location: ../index.php?sec=login');
} else {
    header('Location: ../../index.php?sec=login');
}


?>