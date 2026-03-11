<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Dialisis;

class DialisisController extends Controller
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
        $this->modelo = new Dialisis();
    }

    public function index($request, $response)
    {
        $lista = $this->modelo->todos();
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'dialisis/lista.php', [
            'title' => 'Diálisis Peritoneal',
            'dialisis' => $lista,
            'alerta' => $alerta
        ]);
    }

    /** ===============================
     *  FORMULARIO NUEVO
     *  =============================== */
    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'dialisis/crear.php', [
            'title' => 'Registrar Diálisis',
            'error' => $error
        ]);
    }


    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        // Asegurarnos que id_consolidados_renal nunca sea null
        $data['id_consolidados_renal'] = $data['id_consolidados_renal'] ?? 0;

        // Validar campos vacíos
        $empty = array_filter($data, fn($v) => $v === '' || $v === null);
        if (!empty($empty)) {
            $_SESSION['error'] = 'Por favor complete todos los campos.';
            return $response->withHeader('Location', '/dialisis/nuevo')->withStatus(302);
        }

        if ($this->modelo->insertar($data)) {
            $_SESSION['alerta'] = 'Registro de diálisis guardado correctamente.';
            return $response->withHeader('Location', '/dialisis')->withStatus(302);
        }

        $_SESSION['error'] = 'Error al guardar el registro.';
        return $response->withHeader('Location', '/dialisis/nuevo')->withStatus(302);
    }


    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/dialisis')->withStatus(302);
        }

        $data = $this->modelo->uno($id);
        if (!$data) {
            $_SESSION['error'] = 'Registro no encontrado.';
            return $response->withHeader('Location', '/dialisis')->withStatus(302);
        }

        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);


        return $this->renderer->render($response, 'dialisis/editar.php', [
            'title' => 'Editar Diálisis',
            'id' => $id,
            'data' => $data,
            'error' => $error
        ]);
    }


    public function actualizar($request, $response, $args)
    {
        $id = $args['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/dialisis')->withStatus(302);
        }

        $data = $request->getParsedBody();

        // Asegurarnos que id_consolidados_renal nunca sea null
        $data['id_consolidados_renal'] = $data['id_consolidados_renal'] ?? 0;

        // Validar campos vacíos
        $empty = array_filter($data, fn($v) => $v === '' || $v === null);
        if (!empty($empty)) {
            $_SESSION['error'] = 'Por favor complete todos los campos.';
            return $response->withHeader('Location', '/dialisis/editar/' . $id)->withStatus(302);
        }

        if (!$this->modelo->actualizar($data, $id)) {
            $_SESSION['error'] = 'Error al actualizar el registro.';
            return $response->withHeader('Location', '/dialisis/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Registro de diálisis actualizado correctamente.';
        return $response->withHeader('Location', '/dialisis')->withStatus(302);
    }
}
