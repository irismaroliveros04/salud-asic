<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Cardiovascular;
use SaludAsic\Models\Pacientes;

class CardiovascularController extends Controller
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
        $this->modelo = new Cardiovascular();
    }

    public function index($request, $response)
    {
        $lista = $this->modelo->todos();
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'cardiovascular/lista.php', [
            'title' => 'Lista de Censo Cardiovascular',
            'lista' => $lista,
            'alerta' => $alerta
        ]);
    }



    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        $modeloPaciente = new Pacientes();
        $pacientes = $modeloPaciente->pacientesSinCardiovascular();

        return $this->renderer->render($response, 'cardiovascular/crear.php', [
            'title' => 'Agregar Censo Cardiovascular',
            'error' => $error,
            'pacientes' => $pacientes

        ]);
    }


    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        $camposNormalizar = ['clasificacion_hta', 'municipio', 'centro_salud'];
        foreach ($camposNormalizar as $campo) {
            if (isset($data[$campo])) {
                $data[$campo] = strtolower(trim($data[$campo]));
            }
        }
         $hoy = date('Y-m-d');
    if ($data['fecha'] > $hoy) {
        $_SESSION['error'] = 'La fecha de atención no puede ser mayor al día de hoy.';
        return $response->withHeader('Location', '/cardiovascular/nuevo')->withStatus(302);
    }


        $emptyFields = array_filter($data, fn($v) => empty($v));
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, rellene todos los campos.';
            return $response->withHeader('Location', '/cardiovascular/nuevo')->withStatus(302);
        }

        // Guardar registro 
        $resultado = $this->modelo->insertar([
            'id_censo_paciente' => $data['censo_paciente'],
            'clasificacion_hta' => $data['clasificacion_hta'],
            'complicaciones' => $data['complicaciones'],
            'medicamentos' => $data['medicamentos'],
            'dosis' => $data['dosis'],
            'municipio' => $data['municipio'],
            'centro_salud' => $data['centro_salud'],
            'observaciones' => strtolower($data['observaciones']),
            'fecha'            => $data['fecha']
        ]);

        if ($resultado) {
            $_SESSION['alerta'] = 'Registro cardiovascular guardado correctamente.';
            if (property_exists($this, 'acciones')) {
                $this->acciones->registrarAccion('Registró evaluación cardiovascular ID ' . $resultado);
            }
            return $response->withHeader('Location', '/cardiovascular')->withStatus(302);
        } else {
            $_SESSION['error'] = 'Ocurrió un error al guardar el registro.';
            return $response->withHeader('Location', '/cardiovascular/nuevo')->withStatus(302);
        }
       

        
    }

    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/cardiovascular')->withStatus(302);
        }

        $data = $this->modelo->uno($id);

        if (!$data) {
            $_SESSION['error'] = 'Registro no encontrado.';
            return $response->withHeader('Location', '/cardiovascular')->withStatus(302);
        }

        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'cardiovascular/editar.php', [
            'title' => 'Editar Registro Cardiovascular',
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
            return $response->withHeader('Location', '/cardiovascular')->withStatus(302);
        }

        $data = $request->getParsedBody();

        $emptyFields = array_filter($data, fn($v) => empty($v));
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, rellene todos los campos.';
            return $response->withHeader('Location', '/cardiovascular/editar/' . $id)->withStatus(302);
        }

        $datosActualizados = [
            'id_censo_paciente' => $data['censo_paciente'],
            'clasificacion_hta' => $data['clasificacion_hta'],
            'complicaciones' => $data['complicaciones'],
            'medicamentos' => $data['medicamentos'],
            'dosis' => $data['dosis'],
            'municipio' => $data['municipio'],
            'centro_salud' => $data['centro_salud'],
            'observaciones' => strtolower($data['observaciones']),
            'fecha'            => $data['fecha']

        ];

        $resultado = $this->modelo->actualizar($datosActualizados, $id);

        if (!$resultado) {
            $_SESSION['error'] = 'Error al editar el registro.';
            return $response->withHeader('Location', '/cardiovascular/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Registro cardiovascular actualizado correctamente.';

        if (property_exists($this, 'acciones')) {
            $this->acciones->registrarAccion('Editó evaluación cardiovascular ID ' . $id);
        }

        return $response->withHeader('Location', '/cardiovascular')->withStatus(302);
    }

    public function reportesCardiovascular($request, $response)
    {
        // Filtros por GET
        $centro_salud = $_GET['centro_salud'] ?? null;
        $clasificacion_hta = $_GET['clasificacion_hta'] ?? null;
        $fecha = $_GET['fecha'] ?? null;

        // Llamar al modelo
        $registros = $this->modelo->obtenerReporte(
            $centro_salud,
            $clasificacion_hta,
            $fecha
        );

        return $this->renderer->render($response, 'cardiovascular/reportes.php', [
            'title' => 'Reporte Censo Cardiovascular',
            'registros' => $registros,
            'centroSaludFiltro' => $centro_salud,
            'clasificacionFiltro' => $clasificacion_hta,
            'fechaFiltro' => $fecha
        ]);
    }
}
