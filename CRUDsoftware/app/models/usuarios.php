<?php
require_once __DIR__ . '/../../config/conex.php';

class usuariosModel extends Conexion{

    private $id;
    private $nombre;
    private $apellido;
    private $password;
    private $estatus;

    // Setters
    public function setId($id){ $this->id = $id; }
    public function setNombre($nombre){ $this->nombre = $nombre; }
    public function setApellido($apellido){ $this->apellido = $apellido; }
    public function setPassword($password){ $this->password = $password; }
    public function setEstatus($estatus){ $this->estatus = $estatus; }
    
    // Getters
    public function getId(){ return $this->id; }
    public function getNombre(){ return $this->nombre; }
    public function getApellido(){ return $this->apellido; }
    public function getPassword(){ return $this->password; }
    public function getEstatus(){ return $this->estatus; }

    public function listar(){
        try {
            $sql = "SELECT id, NOMBRE as nombre, apellido, password, estatus, ID_rol FROM usuarios ORDER BY id DESC";
            $stmt = parent::conectar()->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array('success' => true, 'datos' => $data );

        } catch ( Exception $e ) {
            error_log("Error en listar: " . $e->getMessage());
            return array('success' => false, 'error' => 1, 'msj' => $e->getMessage());
        }
    }

    public function consultar(){
        try {
            $sql = "SELECT id, NOMBRE as nombre, apellido, password, estatus, ID_rol FROM usuarios WHERE id = :id";
            $stmt = parent::conectar()->prepare($sql);
            $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array('success' => true, 'datos' => $data );

        } catch ( Exception $e ) {
            error_log("Error en consultar: " . $e->getMessage());
            return array('success' => false, 'error' => 1, 'msj' => $e->getMessage());
        }
    }

    public function crear(){
        try {
            // La contraseña por defecto será la cédula o un valor por defecto
            $passwordDefault = !empty($this->password) ? $this->password : '123456';
            
            $sql = "INSERT INTO usuarios (NOMBRE, apellido, password, estatus, ID_rol) 
                    VALUES (:nombre, :apellido, :password, :estatus, 3)";
            
            $conex = parent::conectar();
            $stmt = $conex->prepare($sql);
            $stmt->bindParam(":nombre", $this->nombre, PDO::PARAM_STR);
            $stmt->bindParam(":apellido", $this->apellido, PDO::PARAM_STR);
            $stmt->bindParam(":password", $passwordDefault, PDO::PARAM_STR);
            $stmt->bindParam(":estatus", $this->estatus, PDO::PARAM_INT);
            
            $stmt->execute();

            return array('success' => true, 'id' => $conex->lastInsertId());

        } catch ( Exception $e ) {
            error_log("Error en crear: " . $e->getMessage());
            return array('success' => false, 'error' => 1, 'msj' => $e->getMessage());
        }
    }

    public function editar(){
        try {
            $sql = "UPDATE usuarios SET 
                    NOMBRE = :nombre, 
                    apellido = :apellido, 
                    estatus = :estatus";
            
            // Si se proporciona una contraseña, la actualizamos
            if (!empty($this->password)) {
                $sql .= ", password = :password";
            }
            
            $sql .= " WHERE id = :id";
            
            $stmt = parent::conectar()->prepare($sql);
            $stmt->bindParam(":nombre", $this->nombre, PDO::PARAM_STR);
            $stmt->bindParam(":apellido", $this->apellido, PDO::PARAM_STR);
            $stmt->bindParam(":estatus", $this->estatus, PDO::PARAM_INT);
            $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);
            
            if (!empty($this->password)) {
                $stmt->bindParam(":password", $this->password, PDO::PARAM_STR);
            }
            
            $stmt->execute();

            return array('success' => true);

        } catch ( Exception $e ) {
            error_log("Error en editar: " . $e->getMessage());
            return array('success' => false, 'error' => 1, 'msj' => $e->getMessage());
        }
    }
//eliminar usuario 
    public function eliminar(){
        try {
            $sql = "DELETE FROM usuarios WHERE id = :id";
            $stmt = parent::conectar()->prepare($sql);
            $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);
            $stmt->execute();

            return array('success' => true);

        } catch ( Exception $e ) {
            error_log("Error en eliminar: " . $e->getMessage());
            return array('success' => false, 'error' => 1, 'msj' => $e->getMessage());
        }
    }
} 
?>