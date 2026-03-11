<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\SaludRespiratoria;
use SaludAsic\Models\Pacientes;

class SaludRespiratoriaController extends Controller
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
        $this->modelo = new SaludRespiratoria();
    }

    public function index($request, $response)
    {
        $lista = $this->modelo->todos();
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'salud_respiratoria/lista.php', [
            'title' => 'Lista de Censo Salud Respiratoria',
            'lista' => $lista,
            'alerta' => $alerta
        ]);
    }

    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        $modeloPaciente = new Pacientes();
        $pacientes = $modeloPaciente->pacientesSinRespiratoria();


        return $this->renderer->render($response, 'salud_respiratoria/crear.php', [
            'title' => 'Registrar Evaluación Respiratoria',
            'error' => $error,
            'pacientes' => $pacientes
        ]);
    }

    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        // Validar campos obligatorios
        $camposObligatorios = ['censo_paciente', 'diagnostico', 'tratamiento_actual', 'fecha'];
        foreach ($camposObligatorios as $campo) {
            if (empty($data[$campo])) {
                $_SESSION['error'] = 'Por favor, rellene todos los campos obligatorios.';
                return $response->withHeader('Location', '/salud_respiratoria/nuevo')->withStatus(302);
            }
        }

         $hoy = date('Y-m-d');
    if ($data['fecha'] > $hoy) {
        $_SESSION['error'] = 'La fecha de atención no puede ser mayor al día de hoy.';
        return $response->withHeader('Location', '/salud_respiratoria/nuevo')->withStatus(302);
    }


        // Guardar registro 
        $resultado = $this->modelo->insertar([
            'id_censo_paciente' => $data['censo_paciente'],
            'diagnostico' => $data['diagnostico'],
            'tratamiento_actual' => $data['tratamiento_actual'],
            'observacion' => $data['observacion'] ?? null,
            'fecha' => $data['fecha']

        ]);

        if ($resultado) {
            $_SESSION['alerta'] = 'Registro respiratorio guardado correctamente.';
            if (property_exists($this, 'acciones')) {
                $this->acciones->registrarAccion('Registró evaluación respiratoria ID ' . $resultado);
            }
            return $response->withHeader('Location', '/salud_respiratoria')->withStatus(302);
        } else {
            $_SESSION['error'] = 'Ocurrió un error al guardar el registro.';
            return $response->withHeader('Location', '/salud_respiratoria/nuevo')->withStatus(302);
        }
   

    }

    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/salud_respiratoria')->withStatus(302);
        }

        $data = $this->modelo->uno($id);

        if (!$data) {
            $_SESSION['error'] = 'Registro no encontrado.';
            return $response->withHeader('Location', '/salud_respiratoria')->withStatus(302);
        }

        $modeloPaciente = new Pacientes();
        $pacientes = $modeloPaciente->todos();
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'salud_respiratoria/editar.php', [
            'title' => 'Editar Registro Respiratorio',
            'id' => $id,
            'data' => $data,
            'pacientes' => $pacientes,
            'error' => $error
        ]);
    }

    public function actualizar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/salud_respiratoria')->withStatus(302);
        }

        $data = $request->getParsedBody();

        // Validar campos obligatorios
        $camposObligatorios = ['censo_paciente', 'diagnostico', 'tratamiento_actual', 'fecha'];
        foreach ($camposObligatorios as $campo) {
            if (empty($data[$campo])) {
                $_SESSION['error'] = 'Por favor, rellene todos los campos obligatorios.';
                return $response->withHeader('Location', '/salud_respiratoria/editar/' . $id)->withStatus(302);
            }
        }

        $datosActualizados = [
            'id_censo_paciente' => $data['censo_paciente'],
            'diagnostico' => $data['diagnostico'],
            'tratamiento_actual' => $data['tratamiento_actual'],
            'observacion' => $data['observacion'] ?? null,
            'fecha' => $data['fecha']

        ];

        $resultado = $this->modelo->actualizar($datosActualizados, $id);

        if (!$resultado) {
            $_SESSION['error'] = 'Error al editar el registro. El paciente ya tiene un censo respiratorio.';
            return $response->withHeader('Location', '/salud_respiratoria/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Registro respiratorio actualizado correctamente.';

        if (property_exists($this, 'acciones')) {
            $this->acciones->registrarAccion('Editó evaluación respiratoria ID ' . $id);
        }
    

        return $response->withHeader('Location', '/salud_respiratoria')->withStatus(302);
    }

public function reportesSaludRespiratoria($request, $response)
{
    // Obtener fechas por GET
    $fecha_inicio = $_GET['fecha_inicio'] ?? null;
    $fecha_fin = $_GET['fecha_fin'] ?? null;

    // Llamar al modelo (ya lo tienes creado)
    $registros = $this->modelo->obtenerReporte(
        $fecha_inicio,
        $fecha_fin
    );

    return $this->renderer->render($response, 'salud_respiratoria/reportes.php', [
        'title' => 'Reporte Censo Salud Respiratoria',
        'registros' => $registros,
        'fechaInicioFiltro' => $fecha_inicio,
        'fechaFinFiltro' => $fecha_fin
    ]);
}

    
}
