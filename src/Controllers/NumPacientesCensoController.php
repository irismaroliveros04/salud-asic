<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\NumPacientesCenso;

class NumPacientesCensoController extends Controller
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
        $this->modelo = new NumPacientesCenso();
    }

    public function index($request, $response)
    {
        $lista = $this->modelo->todos() ?: []; // Siempre un array
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'num_pacientes_censo/lista.php', [
            'title' => 'Número de Pacientes',
            'pacientes' => $lista,
            'alerta' => $alerta
        ]);
    }


    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'num_pacientes_censo/crear.php', [
            'title' => 'Registrar Número de Pacientes',
            'error' => $error
        ]);
    }

    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        // Asegurar que id_consolidados_renal nunca sea null
        $data['id_consolidados_renal'] = $data['id_consolidados_renal'] ?? 0;

        if ($this->modelo->insertar($data)) {
            $_SESSION['alerta'] = 'Registro guardado correctamente.';
            return $response->withHeader('Location', '/num_pacientes_censo')->withStatus(302);
        }

        $_SESSION['error'] = 'Error al guardar el registro.';
        return $response->withHeader('Location', '/num_pacientes_censo/nuevo')->withStatus(302);
    }


    public function editar($request, $response, $args)
    
{
    
    $id = $args['id'] ?? null;

    if (!$id) {
        
        $_SESSION['error'] = 'ID no proporcionado.';

        return $response->withHeader('Location', '/num_pacientes_censo')->withStatus(302);
    }

    $data = $this->modelo->uno($id);

    if (!$data) {
        $error = 'Registro no encontrado. Mostrando formulario vacío.';
        $data = [
            'consultas_primera_m' => '',
            'consultas_primera_f' => '',
            'consultas_sucesivas_m' => '',
            'consultas_sucesivas_f' => '',
            'fecha' => date('Y-m-d')
        ];
    } else {
        $error = '';
    }

    return $this->renderer->render($response, 'num_pacientes_censo/editar.php', [
        'title' => 'Editar Número de Pacientes',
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
        return $response->withHeader('Location', '/num_pacientes_censo')->withStatus(302);
    }

    // Verificamos que el registro exista
    $registroExistente = $this->modelo->uno($id);
    if (!$registroExistente) {
        $_SESSION['error'] = 'No se puede actualizar: registro no existe.';
        return $response->withHeader('Location', '/num_pacientes_censo')->withStatus(302);
    }

    $data = $request->getParsedBody();
    $data['id_consolidados_renal'] = $data['id_consolidados_renal'] ?? 0;

    if (!$this->modelo->actualizar($data, $id)) {
        $_SESSION['error'] = 'Error al actualizar el registro.';
        return $response->withHeader('Location', '/num_pacientes_censo/editar/' . $id)->withStatus(302);
    }

    $_SESSION['alerta'] = 'Registro actualizado correctamente.';
    return $response->withHeader('Location', '/num_pacientes_censo')->withStatus(302);
}

}
