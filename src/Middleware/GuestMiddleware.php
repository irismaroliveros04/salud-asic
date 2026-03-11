<?php

namespace SaludAsic\Middleware;

use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response as SlimResponse;

class GuestMiddleware
{
    public function __invoke(Request $request, RequestHandler $handler)
    {
        // Revisa si la variable usuario_id existe en la sesion
        if (!empty($_SESSION['usuario_id'])) {
            $response = new SlimResponse();
            return $response->withHeader('Location', '/dashboard')->withStatus(302);
        }

        // Si no existe continua a la siguiente ruta
        return $handler->handle($request);
    }
}