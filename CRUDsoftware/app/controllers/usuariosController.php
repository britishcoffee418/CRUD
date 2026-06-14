<?php
// define('DEBUG', true);
// error_reporting(E_ALL);
// ini_set('display_errors', DEBUG ? 'On' : 'Off');

require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/usuarios.php';

class UsuariosController extends BaseController {

    public function ejecutar($action, $data) {
        // Verificar si hay sesión activa (excepto para listar que puede ser público)
        $this->startSession();
        
        // Descomenta la siguiente línea si quieres proteger todas las operaciones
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

    protected function listar($data) {
        $usuarios = new usuariosModel();
        $user = $usuarios->listar();

        if ($user['success']) {
            return $this->jsonResponse([
                'success' => true,
                'data' => $user['datos']
            ]);
        } else {
            return $this->jsonResponse(['success' => false, 'error' => 3, 'msj' => 'Error Al Obtener la Informacion']);
        }
    }

    protected function crear($data) {
        // Validar datos requeridos
        if (empty($data["nombre"]) || empty($data["apellido"])) {
            return $this->jsonResponse(['success' => false, 'msj' => 'Nombre y apellido son requeridos']);
        }
        
        $usuarios = new usuariosModel();
        $usuarios->setNombre($data["nombre"]);
        $usuarios->setApellido($data["apellido"]);
        $usuarios->setPassword($data["password"] ?? $data["cedula"] ?? ''); // Si no viene password, usa cédula o vacío
        $usuarios->setEstatus(1); // Por defecto activo
        
        $user = $usuarios->crear();

        if ($user['success']) {
            return $this->jsonResponse([
                'success' => true,
                'message' => 'Usuario creado correctamente'
            ]);
        } else {
            $errorMsg = $user['msj'] ?? 'Error Al Guardar la Informacion';
            return $this->jsonResponse(['success' => false, 'error' => 3, 'msj' => $errorMsg]);
        }
    }

    protected function consultar($data) {
        if (empty($data["id"])) {
            return $this->jsonResponse(['success' => false, 'msj' => 'ID de usuario requerido']);
        }
        
        $usuarios = new usuariosModel();
        $usuarios->setId($data["id"]);
        $user = $usuarios->consultar();

        if ($user['success'] && !empty($user['datos'])) {
            return $this->jsonResponse([
                'success' => true,
                'data' => $user['datos'][0]
            ]);
        } else {
            return $this->jsonResponse(['success' => false, 'error' => 3, 'msj' => 'Usuario no encontrado']);
        }
    }

    protected function editar($data) {
        // atualizar
        if (empty($data["id"])) {
            return $this->jsonResponse(['success' => false, 'msj' => 'ID de usuario requerido']);
        }
        
        $usuarios = new usuariosModel();
        $usuarios->setId($data["id"]);
        $usuarios->setNombre($data["nombre"] ?? '');
        $usuarios->setApellido($data["apellido"] ?? '');
        $usuarios->setPassword($data["password"] ?? '');
        $usuarios->setEstatus($data["estatus"] ?? 1);
        
        $user = $usuarios->editar();

        if ($user['success']) {
            return $this->jsonResponse([
                'success' => true,
                'message' => 'Usuario actualizado correctamente'
            ]);
        } else {
            $errorMsg = $user['msj'] ?? 'Error Al Actualizar la Informacion';
            return $this->jsonResponse(['success' => false, 'error' => 3, 'msj' => $errorMsg]);
        }
    }

    protected function eliminar($data) {
        if (empty($data["id"])) {
            return $this->jsonResponse(['success' => false, 'msj' => 'ID de usuario requerido']);
        }
        
        $usuarios = new usuariosModel();
        $usuarios->setId($data["id"]);
        $user = $usuarios->eliminar();

        if ($user['success']) {
            return $this->jsonResponse([
                'success' => true,
                'message' => 'Usuario eliminado correctamente'
            ]);
        } else {
            $errorMsg = $user['msj'] ?? 'Error Al Eliminar la Informacion';
            return $this->jsonResponse(['success' => false, 'error' => 3, 'msj' => $errorMsg]);
        }
    }
}

// Verificar si se está llamando directamente
if (isset($_POST['action'])) {
    $controller = new UsuariosController();
    echo $controller->ejecutar($_POST['action'], $_POST);
    exit;
}
?>