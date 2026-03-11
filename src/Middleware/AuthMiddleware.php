<?php

namespace SaludAsic\Middleware;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response as SlimResponse;

class AuthMiddleware
{
    public function __invoke(Request $request, RequestHandler $handler)
    {
        // 1. Revisa si la variable usuario_id existe en la sesión
        if (empty($_SESSION['usuario_id'])) {
            $response = new SlimResponse();
            $_SESSION['error'] = "Vista no autorizada";
            
            // Aplicamos no-cache también a la redirección para evitar bucles de caché
            return $response
                ->withHeader('Location', '/login')
                ->withHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->withStatus(302);
        }

        // 2. Si existe, procesamos la petición para obtener la respuesta del controlador
        $response = $handler->handle($request);

        // 3. Agregamos los encabezados anti-caché a la respuesta final
        return $response
            ->withHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->withHeader('Pragma', 'no-cache')
            ->withHeader('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }
}