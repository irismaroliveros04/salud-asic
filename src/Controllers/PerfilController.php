<?php
namespace SaludAsic\Controllers;

use SaludAsic\Models\Usuario;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class PerfilController {
    private $usuarioModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        $this->usuarioModel = new Usuario();
    }

    /**
     * Muestra el formulario de perfil con los datos actuales
     */
    public function editar(Request $request, Response $response, $args) {
        $usuario_id = $_SESSION['usuario_id'] ?? null;
        if (!$usuario_id) return $response->withHeader('Location', '/login')->withStatus(302);

        $usuario = $this->usuarioModel->getUsuarioById($usuario_id);
        
        if (!$usuario) die("Usuario no encontrado.");

        $titulo = "Mi Perfil"; 
        
        $data = [
            'cedula'   => $usuario['cedula'] ?? '',
            'nombre'   => $usuario['nombre'] ?? '',
            'apellido' => $usuario['apellido'] ?? '',
            'telefono' => $usuario['telefono'] ?? '',
            'correo'   => $usuario['correo'] ?? '',
            'rol'      => $usuario['rol'] ?? ''
        ];

        require __DIR__ . '/../../views/editar_perfil.php';
        return $response;
    }

    /**
     * Procesa la actualización y maneja los errores de duplicados
     */
    public function actualizar(Request $request, Response $response, $args) {
        $usuario_id = $_SESSION['usuario_id'] ?? null;
        if (!$usuario_id) return $response->withHeader('Location', '/login')->withStatus(302);

        $params = $request->getParsedBody();

        // Enviamos los datos al modelo para procesar
        $resultado = $this->usuarioModel->actualizarPerfil($usuario_id, [
            'cedula'   => $params['cedula'] ?? '',
            'nombre'   => $params['nombre'] ?? '',
            'apellido' => $params['apellido'] ?? '',
            'telefono' => $params['telefono'] ?? '',
            'correo'   => $params['correo'] ?? '',
            'clave'    => $params['clave'] ?? ''
        ]);

        // Manejo de respuestas según lo que devuelva el Modelo
        if ($resultado === "ok") {
            // Actualizamos el nombre en sesión por si se editó
            $_SESSION['usuario_nombre'] = $params['nombre'];
            return $response->withHeader('Location', './perfil?success=1')->withStatus(302);

        } elseif ($resultado === "error_cedula") {
            // Si la cédula ya existe en otro usuario
            return $response->withHeader('Location', './perfil?error=cedula')->withStatus(302);

        } elseif ($resultado === "error_telefono") {
            // Si el teléfono ya existe en otro usuario
            return $response->withHeader('Location', './perfil?error=telefono')->withStatus(302);

        } else {
            // Error genérico de base de datos
            return $response->withHeader('Location', './perfil?error=1')->withStatus(302);
        }
    }
}