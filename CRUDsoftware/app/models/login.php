<?php 
// Ajustamos la ruta para incluir el archivo de configuración correctamente
// Usamos __DIR__ para que sea una ruta absoluta en el servidor
require_once __DIR__ . '/../../config/conex.php';

class loginModel extends Conexion{

    private $usuario;
    private $password;

    public function setloginuser($usuario){ $this->usuario = $usuario; }
    public function getloginuser(){ return $this->usuario; }
    public function setpassword($password){ $this->password = $password; }    
    public function getpassword(){ return $this->password; }

    public function IniciarSesion(){

        try {
            // Obtener la conexión de la clase padre
            $conex = parent::conectar(); 
            
            // *** CAMBIO IMPORTANTE: Buscar por la columna NOMBRE ***
            $sql = "SELECT * FROM usuarios WHERE NOMBRE = :nombre_usuario";
            $stmt = $conex->prepare($sql);
            $stmt->bindParam(":nombre_usuario", $this->usuario, PDO::PARAM_STR);
            $stmt->execute();

            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array('success' => true, 'datos' => $data );

        } catch ( Exception $e ) {
            // Es mejor registrar el error en un log que mostrarlo en pantalla
            error_log("Error en IniciarSesion: " . $e->getMessage());
            return array('success' => false, 'error' => 1, 'msj' => 'Error en la consulta de usuario' );
        }
    } 
} 
?>