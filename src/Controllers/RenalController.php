<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Renal;
use SaludAsic\Models\Pacientes;

class RenalController extends Controller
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
        $this->modelo = new Renal();
    }

    public function index($request, $response)
    {
        $lista = $this->modelo->todos();
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'renal/lista.php', [
            'title' => 'Lista de Censo Renal',
            'lista' => $lista,
            'alerta' => $alerta
        ]);
    }

    

    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        $modeloPaciente = new Pacientes();
        $pacientes = $modeloPaciente->pacientesSinRenal();

        return $this->renderer->render($response, 'renal/crear.php', [
            'title' => 'Agregar Censo Renal',
            'error' => $error,
            'pacientes' => $pacientes
        ]);
    }

    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        $camposNormalizar = ['tipo_dialisis', 'etiologia', 'causa_egreso'];
        foreach ($camposNormalizar as $campo) {
            if (isset($data[$campo])) {
                $data[$campo] = strtolower(trim($data[$campo]));
            }
        }

             if (!empty($data['fecha']) && $data['fecha'] > date('Y-m-d')) {
    $_SESSION['error'] = 'No se permiten fechas futuras.';
    return $response->withHeader('Location', '/renal/nuevo')->withStatus(302);


}

        $emptyFields = array_filter($data, fn($v) => empty($v));
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, rellene todos los campos.';
            return $response->withHeader('Location', '/renal/nuevo')->withStatus(302);
        }

        if (!empty($data['fecha_ingreso']) && !empty($data['fecha_egreso']) &&
            strtotime($data['fecha_ingreso']) > strtotime($data['fecha_egreso'])) {
            $_SESSION['error'] = 'La fecha de ingreso no puede ser mayor que la fecha de egreso.';
            return $response->withHeader('Location', '/renal/nuevo')->withStatus(302);
        }

        $resultado = $this->modelo->insertar([
            'id_censo_paciente' => $data['censo_paciente'],
            'tipo_dialisis'     => $data['tipo_dialisis'],
            'etiologia'         => $data['etiologia'],
            'fecha_ingreso'     => $data['fecha_ingreso'],
            'fecha_egreso'      => $data['fecha_egreso'],
            'causa_egreso'      => $data['causa_egreso'],
        ]);

        if ($resultado) {
            $_SESSION['alerta'] = 'Registro renal guardado correctamente.';
            if (property_exists($this, 'acciones')) {
                $this->acciones->registrarAccion('Registró evaluación renal ID ' . $resultado);
            }
            return $response->withHeader('Location', '/renal')->withStatus(302);
        } else {
            $_SESSION['error'] = 'Ocurrió un error al guardar el registro.';
            return $response->withHeader('Location', '/renal/nuevo')->withStatus(302);
        }

   

    }

    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/renal')->withStatus(302);
        }

        $data = $this->modelo->uno($id);

        if (!$data) {
            $_SESSION['error'] = 'Registro no encontrado.';
            return $response->withHeader('Location', '/renal')->withStatus(302);
        }

        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'renal/editar.php', [
            'title' => 'Editar Registro Renal',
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
            return $response->withHeader('Location', '/renal')->withStatus(302);
        }

        $data = $request->getParsedBody();

        // Validar campos obligatorios
        $emptyFields = array_filter($data, fn($v) => empty($v));
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, rellene todos los campos.';
            return $response->withHeader('Location', '/renal/editar/' . $id)->withStatus(302);
        }

        // Validar fechas
        if (!empty($data['fecha_ingreso']) && !empty($data['fecha_egreso']) &&
            strtotime($data['fecha_ingreso']) > strtotime($data['fecha_egreso'])) {
            $_SESSION['error'] = 'La fecha de ingreso no puede ser mayor que la fecha de egreso.';
            return $response->withHeader('Location', '/renal/editar/' . $id)->withStatus(302);
        }

        $datosActualizados = [
            'id_censo_paciente' => $data['censo_paciente'],
            'tipo_dialisis'     => $data['tipo_dialisis'],
            'etiologia'         => $data['etiologia'],
            'fecha_ingreso'     => $data['fecha_ingreso'],
            'fecha_egreso'      => $data['fecha_egreso'],
            'causa_egreso'      => $data['causa_egreso'],
        ];

        $resultado = $this->modelo->actualizar($datosActualizados, $id);

        if (!$resultado) {
            $_SESSION['error'] = 'Error al editar el registro. El paciente ya tiene un censo renal.';
            return $response->withHeader('Location', '/renal/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Registro renal actualizado correctamente.';
        if (property_exists($this, 'acciones')) {
            $this->acciones->registrarAccion('Editó evaluación renal ID ' . $id);
        }

        return $response->withHeader('Location', '/renal')->withStatus(302);
    }

    // ===== Reportes filtrables =====
    public function reportesRenal($request, $response)
    {
        $tipo_dialisis = $_GET['tipo_dialisis'] ?? null;
        $etiologia = $_GET['etiologia'] ?? null;
        $fecha_ingreso = $_GET['fecha_ingreso'] ?? null;

        $registros = $this->modelo->obtenerReporte(
            $tipo_dialisis,
            $etiologia,
            $fecha_ingreso
        );

        return $this->renderer->render($response, 'renal/reportes.php', [
            'title' => 'Reporte Censo Renal',
            'registros' => $registros,
            'tipoDialisisFiltro' => $tipo_dialisis,
            'etiologiaFiltro' => $etiologia,
            'fechaIngresoFiltro' => $fecha_ingreso
        ]);
    }
}
