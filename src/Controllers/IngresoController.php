<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Ingreso;

class IngresoController extends Controller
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
        $this->modelo = new Ingreso();
    }

   
    public function index($request, $response)
    {
        $lista = $this->modelo->todos() ?: []; // Siempre un array
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'ingreso/lista.php', [
            'title' => 'Ingresos',
            'ingresos' => $lista,
            'alerta' => $alerta
        ]);
    }

    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'ingreso/crear.php', [
            'title' => 'Registrar Ingreso',
            'error' => $error
        ]);
    }

   
    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        $data['id_consolidados_salud'] = $data['id_consolidados_salud'] ?? 0;

        if ($this->modelo->insertar($data)) {
            $_SESSION['alerta'] = 'Ingreso guardado correctamente.';
            return $response->withHeader('Location', '/ingreso')->withStatus(302);
        }

        $_SESSION['error'] = 'Error al guardar el ingreso.';
        return $response->withHeader('Location', '/ingreso/nuevo')->withStatus(302);
    }

    
    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/ingreso')->withStatus(302);
        }

        $data = $this->modelo->uno($id);

        if (!$data) {
            $error = 'Registro no encontrado. Mostrando formulario vacío.';
            $data = [
                'id_consolidados_salud' => 0,
                'serie_p' => '',
                'serie_ep' => '',
                'fecha' => date('Y-m-d')
            ];
        } else {
            $error = '';
        }

        return $this->renderer->render($response, 'ingreso/editar.php', [
            'title' => 'Editar Ingreso',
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
            return $response->withHeader('Location', '/ingreso')->withStatus(302);
        }

        $registroExistente = $this->modelo->uno($id);
        if (!$registroExistente) {
            $_SESSION['error'] = 'No se puede actualizar: registro no existe.';
            return $response->withHeader('Location', '/ingreso')->withStatus(302);
        }

        $data = $request->getParsedBody();
        $data['id_consolidados_salud'] = $data['id_consolidados_salud'] ?? 0;

        if (!$this->modelo->actualizar($data, $id)) {
            $_SESSION['error'] = 'Error al actualizar el ingreso.';
            return $response->withHeader('Location', '/ingreso/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Ingreso actualizado correctamente.';
        return $response->withHeader('Location', '/ingreso')->withStatus(302);
    }
}
