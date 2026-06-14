<?php
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/productos.php';

class ProductosController extends BaseController {

    public function ejecutar($action, $data) {
        // Iniciar sesión
        $this->startSession();
        
        // Verificar si hay sesión activa (opcional, descomentar si quieres proteger)
        // if (!isset($_SESSION['session'])) {
        //     return $this->jsonResponse(['success' => false, 'message' => 'Sesión no iniciada'], 401);
        // }
        
        $method = lcfirst($action);
        
        // Validar que el método exista
        if (!method_exists($this, $method)) {
            return $this->jsonResponse(['success' => false, 'message' => 'Acción no reconocida: ' . $action], 404);
        }
        
        return $this->$method($data);
    }

    // Listar todos los productos
    protected function listar($data) {
        $productos = new ProductosModel();
        $result = $productos->listar();

        if ($result['success']) {
            return $this->jsonResponse([
                'success' => true,
                'data' => $result['datos']
            ]);
        } else {
            return $this->jsonResponse([
                'success' => false, 
                'msj' => $result['msj'] ?? 'Error al obtener los productos'
            ]);
        }
    }

    // Obtener un producto específico
    protected function consultar($data) {
        if (empty($data["id"])) {
            return $this->jsonResponse(['success' => false, 'msj' => 'ID de producto requerido']);
        }
        
        $productos = new ProductosModel();
        $productos->setId($data["id"]);
        $result = $productos->consultar();

        if ($result['success'] && !empty($result['datos'])) {
            return $this->jsonResponse([
                'success' => true,
                'data' => $result['datos'][0]
            ]);
        } else {
            return $this->jsonResponse([
                'success' => false, 
                'msj' => 'Producto no encontrado'
            ]);
        }
    }

    // Crear un nuevo producto
    protected function crear($data) {
        // Validar campos requeridos
        $errores = [];
        if (empty($data["nombre"])) $errores[] = "El nombre es requerido";
        if (!isset($data["precio"]) || $data["precio"] === '') $errores[] = "El precio es requerido";
        if (!isset($data["stock"]) || $data["stock"] === '') $errores[] = "El stock es requerido";
        
        if (!empty($errores)) {
            return $this->jsonResponse([
                'success' => false, 
                'msj' => implode(", ", $errores)
            ]);
        }
        
        $productos = new ProductosModel();
        $productos->setNombre($data["nombre"]);
        $productos->setPrecio($data["precio"]);
        $productos->setMarca($data["marca"] ?? '');
        $productos->setCodigoBarras($data["codigo_barras"] ?? 0);
        $productos->setStock($data["stock"]);
        
        $result = $productos->crear();

        if ($result['success']) {
            return $this->jsonResponse([
                'success' => true,
                'message' => 'Producto creado correctamente'
            ]);
        } else {
            return $this->jsonResponse([
                'success' => false, 
                'msj' => $result['msj'] ?? 'Error al guardar el producto'
            ]);
        }
    }

    // Actualizar un producto
    protected function editar($data) {
        // Validar campos requeridos
        if (empty($data["id"])) {
            return $this->jsonResponse(['success' => false, 'msj' => 'ID de producto requerido']);
        }
        
        $errores = [];
        if (empty($data["nombre"])) $errores[] = "El nombre es requerido";
        if (!isset($data["precio"]) || $data["precio"] === '') $errores[] = "El precio es requerido";
        if (!isset($data["stock"]) || $data["stock"] === '') $errores[] = "El stock es requerido";
        
        if (!empty($errores)) {
            return $this->jsonResponse([
                'success' => false, 
                'msj' => implode(", ", $errores)
            ]);
        }
        
        $productos = new ProductosModel();
        $productos->setId($data["id"]);
        $productos->setNombre($data["nombre"]);
        $productos->setPrecio($data["precio"]);
        $productos->setMarca($data["marca"] ?? '');
        $productos->setCodigoBarras($data["codigo_barras"] ?? 0);
        $productos->setStock($data["stock"]);
        
        $result = $productos->editar();

        if ($result['success']) {
            return $this->jsonResponse([
                'success' => true,
                'message' => 'Producto actualizado correctamente'
            ]);
        } else {
            return $this->jsonResponse([
                'success' => false, 
                'msj' => $result['msj'] ?? 'Error al actualizar el producto'
            ]);
        }
    }

    // Eliminar un producto
    protected function eliminar($data) {
        if (empty($data["id"])) {
            return $this->jsonResponse(['success' => false, 'msj' => 'ID de producto requerido']);
        }
        
        $productos = new ProductosModel();
        $productos->setId($data["id"]);
        $result = $productos->eliminar();

        if ($result['success']) {
            return $this->jsonResponse([
                'success' => true,
                'message' => 'Producto eliminado correctamente'
            ]);
        } else {
            return $this->jsonResponse([
                'success' => false, 
                'msj' => $result['msj'] ?? 'Error al eliminar el producto'
            ]);
        }
    }
}

// Verificar si se está llamando directamente
if (isset($_POST['action'])) {
    $controller = new ProductosController();
    echo $controller->ejecutar($_POST['action'], $_POST);
    exit;
}
?>