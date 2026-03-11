<?php

namespace SaludAsic\Controllers;

use Slim\Views\PhpRenderer;
use SaludAsic\Models\Historial;

class Controller {

    protected PhpRenderer $renderer;
    protected $acciones;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->renderer = new PhpRenderer(__DIR__ . '/../../views');
        $this->acciones = new Historial(); 
    }

    protected function verificarAutenticacion($response) {
        if (!isset($_SESSION['usuario_id'])) {
            return $response->withHeader('Location', '/login')->withStatus(302);
        }
        return null; 
    }

    protected function respuestaSinCache($response) {
        return $response
            ->withHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->withHeader('Pragma', 'no-cache')
            ->withHeader('Expires', 'Thu, 01 Jan 1970 00:00:00 GMT');
    }

    protected function generarCSRF() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function proteger(array $rolesPermitidos, $response)
{
    if (!isset($_SESSION['usuario_id'])) {
        return $response->withHeader('Location', '/login')->withStatus(302);
    }

    if (!in_array($_SESSION['rol'], $rolesPermitidos)) {
        return $this->renderer->render(
            $response->withStatus(403),
            'errores/403.php'
        );
    }

    return null;
}

}