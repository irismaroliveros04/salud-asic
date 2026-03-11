<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Complicaciones;

class ComplicacionesController extends Controller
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
        $this->modelo = new Complicaciones();
    }

    /** ===============================
     *  LISTAR COMPLICACIONES
     *  =============================== */
    public function index($request, $response)
    {
        $lista = $this->modelo->todos();
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'complicaciones/lista.php', [
            'title' => 'Lista de Complicaciones',
            'lista' => $lista,
            'alerta' => $alerta
        ]);
    }

    /** ===============================
     *  FORMULARIO NUEVO
     *  =============================== */
    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'complicaciones/crear.php', [
            'title' => 'Agregar Complicaciones',
            'error' => $error
        ]);
    }

    /** ===============================
     *  GUARDAR REGISTRO
     *  =============================== */
    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        // Validar campos vacíos
        $emptyFields = array_filter($data, fn($v) => $v === '' || $v === null);
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, complete todos los campos.';
            return $response->withHeader('Location', '/complicaciones/nuevo')->withStatus(302);
        }

        // Insertar en la base de datos
        $resultado = $this->modelo->insertar([

            'fecha' => $data['fecha'],
            'infarto_miocardio' => $data['infarto_miocardio'],
            'angina_inestable' => $data['angina_inestable'],
            'angina_estable' => $data['angina_estable'],
            'angina_prinzmetal' => $data['angina_prinzmetal'],
            'crisis_hipertensiva' => $data['crisis_hipertensiva'],
            'insuficiencia_cardiaca_hta' => $data['insuficiencia_cardiaca_hta'],
            'edema_agudo_pulmonar' => $data['edema_agudo_pulmonar'],
            'accidente_cerebro_vascular' => $data['accidente_cerebro_vascular']

        ]);

        if ($resultado) {
            $_SESSION['alerta'] = 'Complicación registrada correctamente.';
            return $response->withHeader('Location', '/complicaciones')->withStatus(302);
        } else {
            $_SESSION['error'] = 'Ocurrió un error al guardar la complicación.';
            return $response->withHeader('Location', '/complicaciones/nuevo')->withStatus(302);
        }
    }

    /** ===============================
     *  FORMULARIO EDITAR
     *  =============================== */
    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/complicaciones')->withStatus(302);
        }

        $data = $this->modelo->uno($id);

        if (!$data) {
            $_SESSION['error'] = 'Registro no encontrado.';
            return $response->withHeader('Location', '/complicaciones')->withStatus(302);
        }

        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'complicaciones/editar.php', [
            'title' => 'Editar Complicación',
            'error' => $error,
            'id' => $id,
            'data' => $data
        ]);
    }

    /** ===============================
     *  ACTUALIZAR REGISTRO
     *  =============================== */
    public function actualizar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/complicaciones')->withStatus(302);
        }

        $data = $request->getParsedBody();

        // Validar campos vacíos
        $emptyFields = array_filter($data, fn($v) => $v === '' || $v === null);
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, complete todos los campos.';
            return $response->withHeader('Location', '/complicaciones/editar/' . $id)->withStatus(302);
        }

        $resultado = $this->modelo->actualizar([
            'fecha' => $data['fecha'],
            'infarto_miocardio' => $data['infarto_miocardio'],
            'angina_inestable' => $data['angina_inestable'],
            'angina_estable' => $data['angina_estable'],
            'angina_prinzmetal' => $data['angina_prinzmetal'],
            'crisis_hipertensiva' => $data['crisis_hipertensiva'],
            'insuficiencia_cardiaca_hta' => $data['insuficiencia_cardiaca_hta'],
            'edema_agudo_pulmonar' => $data['edema_agudo_pulmonar'],
            'accidente_cerebro_vascular' => $data['accidente_cerebro_vascular']
        ], $id);

        if (!$resultado) {
            $_SESSION['error'] = 'Error al actualizar la complicación.';
            return $response->withHeader('Location', '/complicaciones/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Complicación actualizada correctamente.';
        return $response->withHeader('Location', '/complicaciones')->withStatus(302);
    }
}
