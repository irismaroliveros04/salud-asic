<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Egreso;

class EgresoController extends Controller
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
        $this->modelo = new Egreso();
    }

    public function index($request, $response)
    {
        $lista = $this->modelo->todos() ?: [];
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'egreso/lista.php', [
            'title' => 'Egresos',
            'egresos' => $lista,
            'alerta' => $alerta
        ]);
    }

    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'egreso/crear.php', [
            'title' => 'Registrar Egreso',
            'error' => $error
        ]);
    }

    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        $data['id_consolidados_salud'] = $data['id_consolidados_salud'] ?? 0;
        $data['fecha'] = $data['fecha'] ?? date('Y-m-d');

        if ($this->modelo->insertar($data)) {
            $_SESSION['alerta'] = 'Egreso guardado correctamente.';
            return $response->withHeader('Location', '/egreso')->withStatus(302);
        }

        $_SESSION['error'] = 'Error al guardar el egreso.';
        return $response->withHeader('Location', '/egreso/nuevo')->withStatus(302);
    }


    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/egreso')->withStatus(302);
        }

        $data = $this->modelo->uno($id);

        if (!$data) {
            $error = 'Registro no encontrado.';
            $data = [
                'id_consolidados_salud' => 0,
                'curacion' => '',
                'defuncion' => '',
                'abandono' => '',
                'transferencia' => '',
                'fracasos' => '',
                'fecha' => date('Y-m-d')
            ];
        } else {
            $error = '';
        }

        return $this->renderer->render($response, 'egreso/editar.php', [
            'title' => 'Editar Egreso',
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
            return $response->withHeader('Location', '/egreso')->withStatus(302);
        }

        $registroExistente = $this->modelo->uno($id);
        if (!$registroExistente) {
            $_SESSION['error'] = 'No se puede actualizar: registro no existe.';
            return $response->withHeader('Location', '/egreso')->withStatus(302);
        }

        $data = $request->getParsedBody();
        $data['id_consolidados_salud'] = $data['id_consolidados_salud'] ?? 0;

        if (!$this->modelo->actualizar($data, $id)) {
            $_SESSION['error'] = 'Error al actualizar el egreso.';
            return $response->withHeader('Location', '/egreso/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Egreso actualizado correctamente.';
        return $response->withHeader('Location', '/egreso')->withStatus(302);
    }


    public function reporte($request, $response)
    {
        $params = $request->getQueryParams();

        $inicio = $params['inicio'] ?? null;
        $fin = $params['fin'] ?? null;

        $reporte = $this->modelo->reporteConsolidado($inicio, $fin);

        return $this->renderer->render($response, 'egreso/reporte.php', [
            'title' => 'Reporte Consolidado de Egresos',
            'reporte' => $reporte,
            'inicio' => $inicio,
            'fin' => $fin
        ]);
    }
}
