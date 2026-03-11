<?php
namespace SaludAsic\Controllers;

use SaludAsic\Models\Pacientes;

class PacientesController extends Controller
{
    public $modelo;

    public function __construct()
    {
        parent::__construct();

        if (!tienePermiso('pacientes')) {
            header('Location: /dashboard');
            exit;
        }

        $this->renderer->setLayout('layout.php');
        $this->modelo = new Pacientes();
    }

    public function index($request, $response)
    {
        $lista = $this->modelo->todos();
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'pacientes/lista.php', [
            'title' => 'Lista de Pacientes',
            'lista' => $lista,
            'alerta' => $alerta
        ]);
    }

    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'pacientes/crear.php', [
            'title' => 'Agregar Paciente',
            'error' => $error
        ]);
    }

    public function reportesVista($request, $response)
    {
        $pacientes = $this->modelo->todosConFiltros($_GET);

        return $this->renderer->render($response, 'pacientes/reporte.php', [
            'title' => 'Reporte de Pacientes',
            'pacientes' => $pacientes
        ]);
    }

    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        $emptyFields = array_filter($data, fn($v) => empty($v));
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, rellene todos los campos.';
            return $response->withHeader('Location', '/pacientes/nuevo')->withStatus(302);
        }

        if ($this->modelo->existePaciente($data['cedula'])) {
            $_SESSION['error'] = 'Ya existe un paciente con esta cédula.';
            return $response->withHeader('Location', '/pacientes/nuevo')->withStatus(302);
        }

        $resultado = $this->modelo->insertar([
            'cedula' => strtolower($data['cedula']),
            'nombre' => strtolower($data['nombre']),
            'apellido' => strtolower($data['apellido']),
            'fecha_nacimiento' => $data['fecha_nacimiento'],
            'sexo' => strtolower($data['sexo']),
            'peso' => (float)$data['peso'],
            'talla' => (float)$data['talla'],
            'direccion' => strtolower($data['direccion'])
        ]);

        if ($resultado) {
            $_SESSION['alerta'] = 'Paciente registrado correctamente.';
            return $response->withHeader('Location', '/pacientes')->withStatus(302);
        }

        $_SESSION['error'] = 'Ocurrió un error al guardar el paciente.';
        return $response->withHeader('Location', '/pacientes/nuevo')->withStatus(302);
    }

    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/pacientes')->withStatus(302);
        }

        $data = $this->modelo->uno($id);

        if (!$data) {
            $_SESSION['error'] = 'Paciente no encontrado.';
            return $response->withHeader('Location', '/pacientes')->withStatus(302);
        }

        return $this->renderer->render($response, 'pacientes/editar.php', [
            'title' => 'Editar Paciente',
            'data' => $data,
            'id' => $id

        ]);
    }

    public function actualizar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/pacientes')->withStatus(302);
        }

        $data = $request->getParsedBody();

        if ($this->modelo->existePaciente($data['cedula'], $id)) {
            $_SESSION['error'] = 'Ya existe otro paciente con esta cédula.';
            return $response->withHeader('Location', '/pacientes/editar/' . $id)->withStatus(302);
        }

        $resultado = $this->modelo->actualizar([
            'cedula' => strtolower($data['cedula']),
            'nombre' => strtolower($data['nombre']),
            'apellido' => strtolower($data['apellido']),
            'fecha_nacimiento' => $data['fecha_nacimiento'],
            'sexo' => strtolower($data['sexo']),
            'peso' => (float)$data['peso'],
            'talla' => (float)$data['talla'],
            'direccion' => strtolower($data['direccion'])
        ], $id);

        $_SESSION['alerta'] = 'Paciente actualizado correctamente.';
        return $response->withHeader('Location', '/pacientes')->withStatus(302);
    }

    public function buscarCedula($request, $response)
    {
        $data = $request->getParsedBody();
        $paciente = $this->modelo->buscarPorCedula($data['cedula'] ?? '');

        $response->getBody()->write(json_encode($paciente));
        return $response->withHeader('Content-Type', 'application/json');
    }
}
