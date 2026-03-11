<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Causa;

class CausaController extends Controller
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
        $this->modelo = new Causa();
    }

    public function index($request, $response)
    {
        $lista = $this->modelo->todos() ?? []; // Siempre un array
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'causas/lista.php', [
            'title' => 'Causas de Enfermedades Renales',
            'causas' => $lista,
            'alerta' => $alerta
        ]);
    }


    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'causas/crear.php', [
            'title' => 'Registrar Causa',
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
            return $response->withHeader('Location', '/causas/nuevo')->withStatus(302);
        }

        if ($this->modelo->insertar($data)) {
            $_SESSION['alerta'] = 'Registro de causa guardado correctamente.';
            return $response->withHeader('Location', '/causas')->withStatus(302);
        }

        $_SESSION['error'] = 'Error al guardar el registro.';
        return $response->withHeader('Location', '/causas/nuevo')->withStatus(302);
    }
    

   
    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/causas')->withStatus(302);
        }

        $data = $this->modelo->uno($id);
        if (!$data) {
            $_SESSION['error'] = 'Registro no encontrado.';
            return $response->withHeader('Location', '/causas')->withStatus(302);
        }

        return $this->renderer->render($response, 'causas/editar.php', [
            'title' => 'Editar Causa',
            'id' => $id,
            'data' => $data
        ]);
    }

    /** ===============================
     *  ACTUALIZAR
     *  =============================== */
    public function actualizar($request, $response, $args)
    {
        $id = $args['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/causas')->withStatus(302);
        }

        $data = $request->getParsedBody();

        // Asegurarnos que id_consolidados_renal nunca sea null
        $data['id_consolidados_renal'] = $data['id_consolidados_renal'] ?? 0;

        // Validar campos vacíos
        $empty = array_filter($data, fn($v) => $v === '' || $v === null);
        if (!empty($empty)) {
            $_SESSION['error'] = 'Por favor complete todos los campos.';
            return $response->withHeader('Location', '/causas/editar/' . $id)->withStatus(302);
        }

        if (!$this->modelo->actualizar($data, $id)) {
            $_SESSION['error'] = 'Error al actualizar el registro.';
            return $response->withHeader('Location', '/causas/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Registro de causa actualizado correctamente.';
        return $response->withHeader('Location', '/causas')->withStatus(302);
    }
}
