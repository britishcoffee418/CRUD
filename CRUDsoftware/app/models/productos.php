<?php
require_once __DIR__ . '/../../config/conex.php';

class ProductosModel extends Conexion{

    private $id;
    private $precio;
    private $nombre;
    private $marca;
    private $codigo_barras;
    private $stock;

    // Setters
    public function setId($id){ $this->id = $id; }
    public function setPrecio($precio){ $this->precio = $precio; }
    public function setNombre($nombre){ $this->nombre = $nombre; }
    public function setMarca($marca){ $this->marca = $marca; }
    public function setCodigoBarras($codigo_barras){ $this->codigo_barras = $codigo_barras; }
    public function setStock($stock){ $this->stock = $stock; }
    
    // Getters
    public function getId(){ return $this->id; }
    public function getPrecio(){ return $this->precio; }
    public function getNombre(){ return $this->nombre; }
    public function getMarca(){ return $this->marca; }
    public function getCodigoBarras(){ return $this->codigo_barras; }
    public function getStock(){ return $this->stock; }

    // Listar todos los productos
    public function listar(){
        try {
            $sql = "SELECT ID, precio, Nombre, Marca, Codigo_barras, stock FROM productos ORDER BY ID DESC";
            $stmt = parent::conectar()->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array('success' => true, 'datos' => $data);

        } catch ( Exception $e ) {
            error_log("Error en listar productos: " . $e->getMessage());
            return array('success' => false, 'error' => 1, 'msj' => $e->getMessage());
        }
    }

    // Consultar un producto específico
    public function consultar(){
        try {
            $sql = "SELECT ID, precio, Nombre, Marca, Codigo_barras, stock FROM productos WHERE ID = :id";
            $stmt = parent::conectar()->prepare($sql);
            $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array('success' => true, 'datos' => $data);

        } catch ( Exception $e ) {
            error_log("Error en consultar producto: " . $e->getMessage());
            return array('success' => false, 'error' => 1, 'msj' => $e->getMessage());
        }
    }

    // Crear un nuevo producto
    public function crear(){
        try {
            $sql = "INSERT INTO productos (precio, Nombre, Marca, Codigo_barras, stock) 
                    VALUES (:precio, :nombre, :marca, :codigo_barras, :stock)";
            
            $conex = parent::conectar();
            $stmt = $conex->prepare($sql);
            $stmt->bindParam(":precio", $this->precio);
            $stmt->bindParam(":nombre", $this->nombre, PDO::PARAM_STR);
            $stmt->bindParam(":marca", $this->marca, PDO::PARAM_STR);
            $stmt->bindParam(":codigo_barras", $this->codigo_barras);
            $stmt->bindParam(":stock", $this->stock);
            
            $stmt->execute();

            return array('success' => true, 'id' => $conex->lastInsertId());

        } catch ( Exception $e ) {
            error_log("Error en crear producto: " . $e->getMessage());
            return array('success' => false, 'error' => 1, 'msj' => $e->getMessage());
        }
    }

    // Actualizar un producto
    public function editar(){
        try {
            $sql = "UPDATE productos SET 
                    precio = :precio, 
                    Nombre = :nombre, 
                    Marca = :marca, 
                    Codigo_barras = :codigo_barras, 
                    stock = :stock 
                    WHERE ID = :id";
            
            $stmt = parent::conectar()->prepare($sql);
            $stmt->bindParam(":precio", $this->precio);
            $stmt->bindParam(":nombre", $this->nombre, PDO::PARAM_STR);
            $stmt->bindParam(":marca", $this->marca, PDO::PARAM_STR);
            $stmt->bindParam(":codigo_barras", $this->codigo_barras);
            $stmt->bindParam(":stock", $this->stock);
            $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);
            
            $stmt->execute();

            return array('success' => true);

        } catch ( Exception $e ) {
            error_log("Error en editar producto: " . $e->getMessage());
            return array('success' => false, 'error' => 1, 'msj' => $e->getMessage());
        }
    }

    // Eliminar un producto
    public function eliminar(){
        try {
            $sql = "DELETE FROM productos WHERE ID = :id";
            $stmt = parent::conectar()->prepare($sql);
            $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);
            $stmt->execute();

            return array('success' => true);

        } catch ( Exception $e ) {
            error_log("Error en eliminar producto: " . $e->getMessage());
            return array('success' => false, 'error' => 1, 'msj' => $e->getMessage());
        }
    }
} 
?>