<?php

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../modelo/usuario.php";

class UsuarioController {

    private $modelusuario;

    public function __construct() {
        $this->modelusuario = new Usuario();
    }

    // 🔐 Validar Usuario (Login)
    public function validarusuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $contraseña = $_POST['contraseña'] ?? '';

            $usuario = $this->modelusuario->login($email, $contraseña);

            session_start();
            if ($usuario) {
                $_SESSION['usuario'] = $usuario;
                header("Location: ../vista/view/perfil.php");
                exit();
            } else {
                $_SESSION['error'] = "Credenciales incorrectas.";
                header("Location: ../vista/view/login.php");
                exit();
            }
        }
    }

    // 📝 Registro desde formulario
    public function registrarUsuario() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $rol = $_POST['rol'] ?? '';
            $contraseña = $_POST['contraseña'] ?? '';

            // El modelo ya hace el hash, no es necesario hacerlo aquí
            $this->modelusuario->crearUsuario($nombre, $email, $telefono, $rol, $contraseña);

            header("Location: ../vista/view/perfil.php");
            exit();
        }
    }

    // 🚪 Cerrar sesión
    public function cerrarsesion() {
        session_start();
        session_unset();
        session_destroy();
        header("Location: ../vista/view/login.php");
        exit();
    }

    // ⚠️ Métodos como actualizarUsuario, eliminarUsuario, crearUsuarios NO existen en el modelo actual
    // Si los necesitas, deberás implementarlos en Usuario.php

}

// 🧭 Controlador de acciones
if (isset($_POST['accion'])) {
    $objeto = new UsuarioController();

    switch ($_POST['accion']) {
        case 'login':
            $objeto->validarusuario();
            break;
        case 'registrar':
            $objeto->registrarUsuario();
            break;
        case 'cerrar':
            $objeto->cerrarsesion();
            break;
        // ⚠️ Los siguientes casos requieren que implementes los métodos en Usuario.php
        // case 'actualizar':
        //     $objeto->actualizarUsuario();
        //     break;
        // case 'eliminar':
        //     $objeto->eliminarUsuario();
        //     break;
    }
}

?>
