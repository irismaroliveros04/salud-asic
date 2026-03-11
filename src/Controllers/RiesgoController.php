<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Riesgo;

class RiesgoController extends Controller
{
    public $modelo;

    public function __construct()

    {
        parent::__construct();

        if (!tienePermiso('programas')) {
            header('Location: /dashboard');
            exit;
        }
        $this->renderer->setLayout('layout.php');
        $this->modelo = new Riesgo();
    }

    /** LISTAR RIESGOS */
    public function index($request, $response)
    {
        $lista = $this->modelo->todos();
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'riesgo/lista.php', [
            'title' => 'Lista de Alto Riesgos en HTA',
            'riesgos' => $lista,
            'alerta' => $alerta
        ]);
    }

    /** FORMULARIO NUEVO */
    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'riesgo/crear.php', [
            'title' => 'Agregar Alto Riesgos en HTA',
            'error' => $error
        ]);
    }

    /** GUARDAR REGISTRO */
    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        $emptyFields = array_filter($data, fn($v) => $v === '' || $v === null);
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, complete todos los campos.';
            return $response->withHeader('Location', '/riesgo/nuevo')->withStatus(302);
        }

        $resultado = $this->modelo->insertar($data);

        if ($resultado) {
            $_SESSION['alerta'] = 'Alto Riesgos en HTA registrado correctamente.';
            return $response->withHeader('Location', '/riesgo')->withStatus(302);
        } else {
            $_SESSION['error'] = 'Ocurrió un error al guardar el riesgo.';
            return $response->withHeader('Location', '/riesgo/nuevo')->withStatus(302);
        }
    }

    /** FORMULARIO EDITAR */
    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/riesgo')->withStatus(302);
        }

        $data = $this->modelo->uno($id);
        if (!$data) {
            $_SESSION['error'] = 'Registro no encontrado.';
            return $response->withHeader('Location', '/riesgo')->withStatus(302);
        }

        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'riesgo/editar.php', [
            'title' => 'Editar Riesgo',
            'error' => $error,
            'id' => $id,
            'data' => $data
        ]);
    }

    /** ACTUALIZAR REGISTRO */
    public function actualizar($request, $response, $args)
    {
        $id = $args['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/riesgo')->withStatus(302);
        }

        $data = $request->getParsedBody();
        $emptyFields = array_filter($data, fn($v) => $v === '' || $v === null);
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, complete todos los campos.';
            return $response->withHeader('Location', '/riesgo/editar/' . $id)->withStatus(302);
        }

        $resultado = $this->modelo->actualizar($data, $id);

        if (!$resultado) {
            $_SESSION['error'] = 'Error al actualizar el Alto Riesgos en HTA.';
            return $response->withHeader('Location', '/riesgo/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Alto Riesgos en HTA actualizado correctamente.';
        return $response->withHeader('Location', '/riesgo')->withStatus(302);
    }
}
