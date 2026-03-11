<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Total;

class TotalController extends Controller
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
        $this->modelo = new Total();
    }

    public function index($request, $response)
    {
        $lista = $this->modelo->todos();
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'total/lista.php', [
            'title' => 'Lista de Totales de Casos Cardio',
            'totales' => $lista,
            'alerta' => $alerta
        ]);
    }


    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'total/crear.php', [
            'title' => 'Agregar Totales de Casos Cardio',
            'title' => 'Registrar Total Cardio',
            'error' => $error
        ]);
    }


    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        $emptyFields = array_filter($data, fn($v) => $v === '' || $v === null);
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, complete todos los campos.';
            return $response->withHeader('Location', '/total/nuevo')->withStatus(302);
        }

        $resultado = $this->modelo->insertar($data);

        if ($resultado) {
            $_SESSION['alerta'] = 'Registro de total creado correctamente.';
            return $response->withHeader('Location', '/total')->withStatus(302);
        } else {
            $_SESSION['error'] = 'Ocurrió un error al guardar el registro.';
            return $response->withHeader('Location', '/total/nuevo')->withStatus(302);
        }
    }

    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/total')->withStatus(302);
        }

        $data = $this->modelo->uno($id);
        if (!$data) {
            $_SESSION['error'] = 'Registro no encontrado.';
            return $response->withHeader('Location', '/total')->withStatus(302);
        }

        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'total/editar.php', [
            'title' => 'Editar Total Cardio',
            'error' => $error,
            'id' => $id,
            'data' => $data
        ]);
    }

    public function actualizar($request, $response, $args)
    {
        $id = $args['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/total')->withStatus(302);
        }

        $data = $request->getParsedBody();
        $emptyFields = array_filter($data, fn($v) => $v === '' || $v === null);
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, complete todos los campos.';
            return $response->withHeader('Location', '/total/editar/' . $id)->withStatus(302);
        }

        $resultado = $this->modelo->actualizar($data, $id);

        if (!$resultado) {
            $_SESSION['error'] = 'Error al actualizar el registro.';
            return $response->withHeader('Location', '/total/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Registro actualizado correctamente.';
        return $response->withHeader('Location', '/total')->withStatus(302);
    }
}
