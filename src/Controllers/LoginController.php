<?php 

namespace SaludAsic\Controllers;

use Slim\Psr7\Request;
use Slim\Psr7\Response;

use SaludAsic\Models\Usuario;

class LoginController extends Controller

{
    public function login(Request $request, Response $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);
        return $this->renderer->render($response, 'login.php', [
            "error" => $error
        ]);
        $html = file_get_contents(__DIR__ . "/../../views/login.php");

        return $html;
    }


   public function iniciarSesion($request, $response) {
    $data = $request->getParsedBody();
    $correo = $data['correo'] ?? null;
    $clave = $data['clave'] ?? null;

    if (empty($correo) || empty($clave)) {
        $_SESSION['error'] = "Por favor, completa ambos campos.";
        return $response->withHeader('Location', '/login')->withStatus(302);
    }

    $modelo = new Usuario();
    $resultado = $modelo->autenticar($correo, $clave);

    if ($resultado['error'] !== null) {
        $_SESSION['error'] = $resultado['error'];
        return $response->withHeader('Location', '/login')->withStatus(302);
    }

    // ✅ Guardar usuario y rol en sesión
    $_SESSION['usuario_id']     = $resultado['usuario']['id'];
    $_SESSION['usuario_nombre'] = $resultado['usuario']['nombre'];
    $_SESSION['rol']            = $resultado['usuario']['rol'];

    // Registrar acción
    $this->acciones->registrarAccion('Inicio de sesión');

    return $response->withHeader('Location', '/dashboard')->withStatus(302);
}


     public function cerrarSesion($request, $response)
    {   
        $this->acciones->registrarAccion('Cierre de sesion');
        session_unset();
        session_destroy();
        

        return $response->withHeader('Location', '/login')->withStatus(302);


    }

   


    

}
