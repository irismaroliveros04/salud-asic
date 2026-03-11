<?php
namespace SaludAsic\Controllers;

use SaludAsic\Models\ConsultaRes;

class ConsultaResController extends Controller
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
        $this->modelo = new ConsultaRes();
    }

    public function index($request, $response)
    {
        $params = $request->getQueryParams();
        $fechaInicio = $params['fecha_inicio'] ?? null;
        $fechaFin = $params['fecha_fin'] ?? null;

        if ($fechaInicio && $fechaFin) {
            $lista = $this->modelo->filtrarRangoFechas($fechaInicio, $fechaFin);
        } else {
            $lista = $this->modelo->todos();
        }

        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'consulta_res/lista.php', [
            'title' => 'Lista de Consultas Respiratorias',
            'consultas' => $lista,
            'alerta' => $alerta,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin
        ]);
    }

    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'consulta_res/crear.php', [
            'title' => 'Registrar Consulta Respiratoria',
            'error' => $error
        ]);
    }

    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        $emptyFields = array_filter($data, fn($v) => $v === '' || $v === null);
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, complete todos los campos.';
            return $response->withHeader('Location', '/consulta_res/nuevo')->withStatus(302);
        }

        $resultado = $this->modelo->insertar($data);

        if ($resultado) {
            $_SESSION['alerta'] = 'Consulta registrada correctamente.';
            return $response->withHeader('Location', '/consulta_res')->withStatus(302);
        } else {
            $_SESSION['error'] = 'Ocurrió un error al guardar la consulta.';
            return $response->withHeader('Location', '/consulta_res/nuevo')->withStatus(302);
        }
    }

    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;
        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/consulta_res')->withStatus(302);
        }

        $data = $this->modelo->uno($id);
        if (!$data) {
            $_SESSION['error'] = 'Registro no encontrado.';
            return $response->withHeader('Location', '/consulta_res')->withStatus(302);
        }

        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'consulta_res/editar.php', [
            'title' => 'Editar Consulta Respiratoria',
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
            return $response->withHeader('Location', '/consulta_res')->withStatus(302);
        }

        $data = $request->getParsedBody();
        $emptyFields = array_filter($data, fn($v) => $v === '' || $v === null);
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, complete todos los campos.';
            return $response->withHeader('Location', '/consulta_res/editar/' . $id)->withStatus(302);
        }

        $resultado = $this->modelo->actualizar($data, $id);

        if (!$resultado) {
            $_SESSION['error'] = 'Error al actualizar el registro.';
            return $response->withHeader('Location', '/consulta_res/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Consulta actualizada correctamente.';
        return $response->withHeader('Location', '/consulta_res')->withStatus(302);
    }
}
