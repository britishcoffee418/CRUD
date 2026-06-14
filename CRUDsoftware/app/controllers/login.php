<?php
// Ajustamos las rutas para que sean correctas
require_once __DIR__ . '/../core/BaseController.php';
require_once __DIR__ . '/../models/login.php';

class LoginAjaxController extends BaseController {

    public function ejecutar($action, $data) {
        $method = lcfirst($action);

        if (method_exists($this, $method)) {
            return $this->$method($data);
        } else {
            return $this->jsonResponse(['success' => false, 'message' => 'Acción no reconocida'], 404);
        }
    }

    protected function iniciarSesion($data) {

        if (!isset($data["usuario"]) || !isset($data["password"])) {
            return $this->jsonResponse(['success' => false, 'error' => 1, 'msj' => 'Faltan Credenciales'], 400);
        }

        $login = new loginModel();
        $login->setloginuser($data["usuario"]);
        $user = $login->IniciarSesion();

        // *** CORRECCIÓN DE LA LÓGICA DE VALIDACIÓN ***
        // Verificamos si la consulta fue exitosa y si hay al menos un resultado
        if ($user['success'] && isset($user['datos'][0])) {
            
            $usuarioDB = $user['datos'][0];
            
            // *** CORRECCIÓN: Comparamos con 'password' y 'NOMBRE' de la BD ***
            // La base de datos guarda el password en texto plano, lo cual NO es seguro.
            // Por ahora lo dejamos así para que funcione, pero es crucial mejorarlo después.
            if ($usuarioDB['password'] == $data["password"]) {

                $this->startSession();

                // Guardamos en la sesión los datos del usuario
                $_SESSION['id']  = $usuarioDB['id'];
                $_SESSION['nombre']  = $usuarioDB['NOMBRE']; // Guardamos el nombre de usuario
                $_SESSION['ID_rol']  = $usuarioDB['ID_rol'];
                $_SESSION['session']  = true;
                
                // También puedes guardar el estatus si lo necesitas
                // $_SESSION['estatus'] = $usuarioDB['estatus'];

                return $this->jsonResponse([
                    'success' => true,
                    'session' => $_SESSION,
                    'url'     => 'home'
                ]);
            } else {
                // Contraseña Incorrecta
                return $this->jsonResponse(['success' => false, 'error' => 3, 'msj' => 'Contraseña Incorrecta']);
            }

        } else {
            // Datos incorrectos o usuario no encontrado
            return $this->jsonResponse(['success' => false, 'error' => 2, 'msj' => 'Usuario No Encontrado']);
        }
    }
}

if (isset($_POST['action'])) {
    $controller = new LoginAjaxController();
    $controller->ejecutar($_POST['action'], $_POST);
}
?>