<?php 
namespace SaludAsic\Controllers;

use SaludAsic\Models\Medicamento;
use SaludAsic\Models\Pacientes; 


class MedicamentoController extends Controller
{
    public $modelo;
    public $modeloPacientes; 

    public function __construct()
    {
        parent::__construct();
        if (!tienePermiso('medicamentos')) {
            header('Location: /dashboard');
            exit;
        }
        $this->renderer->setLayout('layout.php');
        $this->modelo = new Medicamento();
        $this->modeloPacientes = new Pacientes(); 

    }

    
    public function index($request, $response)
    {
        $lista = $this->modelo->todos();
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'medicamentos/lista.php', [
            'title' => 'Lista de Entregas de Medicamentos',
            'lista' => $lista,
            'alerta' => $alerta
        ]);
    }

    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? ''; 
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'medicamentos/crear.php', [
            'title' => 'Agregar Medicamento',
            'error' => $error
        ]);
    }

    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        //  Verificar campos vacíos
        $emptyFields = array_filter($data, fn($v) => empty($v));
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, rellene todos los campos.';
            return $response->withHeader('Location', '/medicamentos/nuevo')->withStatus(302);
        }

        //  Validar duplicado (cédula + medicamento)
        if ($this->modelo->existeEntrega($data['cedula'], $data['medicamento'])) {
            $_SESSION['error'] = 'Ya se ha registrado una entrega para este paciente con este medicamento.';
            return $response->withHeader('Location', '/medicamentos/nuevo')->withStatus(302);
        }

        // Insertar en la base de datos

        
        $resultado =  $this->modelo->insertar([
            'fecha' => $data['fecha'],
            'nombre' => ucwords(strtolower($data['nombre'])),
            'apellido' => ucwords(strtolower($data['apellido'])),
            'cedula' => $data['cedula'],
            'edad' => $data['edad'],
            'sexo' => $data['sexo'],
            'hipertension_arterial' => $data['hipertension_arterial'],
            'direccion' => $data['direccion'],
            'medicamento' => ucwords(strtolower($data['medicamento'])),
        ]);

        if ($resultado) {
            $_SESSION['alerta'] = 'Entrega registrada correctamente.';
            return $response->withHeader('Location', '/medicamentos')->withStatus(302);
        } else {
            $_SESSION['error'] = 'Ocurrió un error al guardar la entrega.';
        $this->acciones->registrarAccion('Creo un nuevo medicamento ID ' . $resultado);

            return $response->withHeader('Location', '/medicamentos/nuevo')->withStatus(302);
        }
    }
 
   
    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/medicamentos')->withStatus(302);
        }

        $data = $this->modelo->uno($id);

        if (!$data) {
            $_SESSION['error'] = 'Medicamento no encontrado.';
            return $response->withHeader('Location', '/medicamentos')->withStatus(302);
        }

        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);



        return $this->renderer->render($response, 'medicamentos/editar.php', [
            'title' => 'Editar medicamento',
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
            return $response->withHeader('Location', '/medicamentos')->withStatus(302);
        }

        $data = $request->getParsedBody();

        // Validar campos vacíos
        $emptyFields = array_filter($data, fn($v) => empty($v));
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, rellene todos los campos.';
            return $response->withHeader('Location', '/medicamentos/editar/' . $id)->withStatus(302);
        }

        // Preparar datos
        $datosActualizados = [
            'fecha' => $data['fecha'],
            'nombre' => ucwords(strtolower($data['nombre'])),
            'apellido' => ucwords(strtolower($data['apellido'])),
            'cedula' => $data['cedula'],
            'edad' => $data['edad'],
            'sexo' => $data['sexo'],
            'hipertension_arterial' => $data['hipertension_arterial'],
            'direccion' => $data['direccion'],
            'medicamento' => ucwords(strtolower($data['medicamento'])),
        ];

        $resultado = $this->modelo->actualizar($datosActualizados, $id );

        if (!$resultado) {
            $_SESSION['error'] = 'Error al editar el medicamento.';
            return $response->withHeader('Location', '/medicamentos/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Se ha editado un medicamento exitosamente.';

        // Registrar acción solo si existe el modelo 
        if (property_exists($this, 'acciones')) {
            $this->acciones->registrarAccion('Editó el medicamento ID ' . $id);
        }
        
        return $response->withHeader('Location', '/medicamentos')->withStatus(302);
    }

    public function buscarPaciente($request, $response)
{
    $body = $request->getBody()->getContents();
    $data = json_decode($body, true); // leer JSON
    $cedula = $data['cedula'] ?? '';

    // Buscar paciente en el censo usando el modelo correcto
    $paciente = $this->modeloPacientes->buscarPorCedula($cedula);

    $response->getBody()->write(json_encode($paciente));
    return $response->withHeader('Content-Type', 'application/json');
}

public function reportesVista($request, $response)
{
    $entregas = $this->modelo->todosConFiltros($_GET);

    return $this->renderer->render($response, 'medicamentos/reportes.php', [
        'title'    => 'Reporte de Entrega de Medicamentos',
        'entregas' => $entregas
    ]);
}



    
}
