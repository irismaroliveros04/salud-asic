<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Sesiones;

class SesionesController extends Controller
{
    public $modelo;

    public function __construct()
    {
        parent::__construct();
        if (!tienePermiso('sesiones')) {
            header('Location: /dashboard');
            exit;
        }
        $this->renderer->setLayout('layout.php');
        $this->modelo = new Sesiones();
    }


    public function index($request, $response)
    {
        $lista = $this->modelo->todos();
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        return $this->renderer->render($response, 'sesiones/lista.php', [
            'title' => 'Lista de Sesiones Educativas',
            'lista' => $lista,
            'alerta' => $alerta
        ]);
    }


    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'sesiones/crear.php', [
            'title' => 'Agregar Sesiones Educativa',
            'error' => $error
        ]);
    }


    public function guardar($request, $response)
    {
        $data = $request->getParsedBody();

        // Validar campos vacíos
        $emptyFields = array_filter($data, fn($v) => empty($v));
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, rellene todos los campos.';
            return $response->withHeader('Location', '/sesiones/nuevo')->withStatus(302);
        }

        // Validar duplicado (programa + fecha)
        if ($this->modelo->existeSesion($data['programa_salud'], $data['fecha_actividad'])) {
            $_SESSION['error'] = 'Ya existe una sesión registrada para este programa en esa fecha.';
            return $response->withHeader('Location', '/sesiones/nuevo')->withStatus(302);
        }

        // Insertar sesión educativa
        $resultado = $this->modelo->insertar([
            'programa_salud' => strtolower($data['programa_salud']),
            'descripcion_actividad' => strtolower($data['descripcion_actividad']),
            'tema' => strtolower($data['tema']),
            'fecha_actividad' => $data['fecha_actividad'],
            'estado' => strtolower($data['estado']),
            'lugar' => strtolower($data['lugar']),
            'num_participante' => (int)$data['num_participante'],
            'responsables' => strtolower($data['responsables']),
            'individual_colectivamente' => strtolower($data['individual_colectivamente']),
        ]);

        if ($resultado) {
            $_SESSION['alerta'] = 'Sesión educativa registrada correctamente.';
            if (property_exists($this, 'acciones')) {
                $this->acciones->registrarAccion('Registró una nueva sesión educativa ID ' . $resultado);
            }
            return $response->withHeader('Location', '/sesiones')->withStatus(302);
        } else {
            $_SESSION['error'] = 'Ocurrió un error al guardar la sesión educativa.';
            return $response->withHeader('Location', '/sesiones/nuevo')->withStatus(302);
        }
    }


    public function editar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] = 'ID no proporcionado.';
            return $response->withHeader('Location', '/sesiones')->withStatus(302);
        }

        $data = $this->modelo->uno($id);

        if (!$data) {
            $_SESSION['error'] = 'Sesión educativa no encontrada.';
            return $response->withHeader('Location', '/sesiones')->withStatus(302);
        }

        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        return $this->renderer->render($response, 'sesiones/editar.php', [
            'title' => 'Editar Sesión Educativa',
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
            return $response->withHeader('Location', '/sesiones')->withStatus(302);
        }

        $data = $request->getParsedBody();

        // Validar campos vacíos
        $emptyFields = array_filter($data, fn($v) => empty($v));
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor, rellene todos los campos.';
            return $response->withHeader('Location', '/sesiones/editar/' . $id)->withStatus(302);
        }

        // Preparar datos para actualizar
        $datosActualizados = [
            'programa_salud' => strtolower($data['programa_salud']),
            'descripcion_actividad' => strtolower($data['descripcion_actividad']),
            'tema' => strtolower($data['tema']),
            'fecha_actividad' => $data['fecha_actividad'],
            'estado' => strtolower($data['estado']),
            'lugar' => strtolower($data['lugar']),
            'num_participante' => (int)$data['num_participante'],
            'responsables' => strtolower($data['responsables']),
            'individual_colectivamente' => strtolower($data['individual_colectivamente']),
        ];

        $resultado = $this->modelo->actualizar($datosActualizados, $id);

        if (!$resultado) {
            $_SESSION['error'] = 'Error al editar la sesión educativa.';
            return $response->withHeader('Location', '/sesiones/editar/' . $id)->withStatus(302);
        }

        $_SESSION['alerta'] = 'Sesión educativa actualizada correctamente.';

        if (property_exists($this, 'acciones')) {
            $this->acciones->registrarAccion('Editó la sesión educativa ID ' . $id);
        }

        return $response->withHeader('Location', '/sesiones')->withStatus(302);
    }


    public function reportesSesionesEducativas($request, $response)
    {
        // Obtener fecha desde GET, si no hay, tomar todas
        $fecha = $_GET['fecha'] ?? null;

        // Obtener sesiones educativas desde el modelo, filtrando por fecha
        $sesiones = $this->modelo->obtenerSesionesPorFecha($fecha);

        // Renderizar la vista del reporte
        return $this->renderer->render($response, 'sesiones/reporte.php', [
            'title' => 'Reporte de Sesiones Educativas',
            'sesiones' => $sesiones,
            'fechaFiltro' => $fecha
        ]);
    }

    public function cancelar($request, $response)
    {
        // 1. Obtener los datos del formulario
        $data = $request->getParsedBody();
        $id = $data['id_sesion'] ?? null;
        $motivo = $data['motivo'] ?? 'No especificado';

        if (!$id) {
            $_SESSION['error'] = 'ID de sesión no válido.';
            return $response->withHeader('Location', '/sesiones')->withStatus(302);
        }

        // 2. Llamar al modelo (corregido a $this->modelo)
        // Pasamos el estado 'cancelada' y el motivo
        $resultado = $this->modelo->cancelarSesion($id, $motivo);

        if ($resultado) {
            $_SESSION['alerta'] = 'La planificación ha sido cancelada correctamente.';

            // Registrar en el historial de acciones si existe el componente
            if (property_exists($this, 'acciones')) {
                $this->acciones->registrarAccion("Canceló la sesión ID $id. Motivo: $motivo");
            }
        } else {
            $_SESSION['error'] = 'No se pudo cancelar la sesión educativa.';
        }

        return $response->withHeader('Location', '/sesiones')->withStatus(302);
    }

    public function activar($request, $response, $args)
    {
        $id = $args['id'] ?? null;

        // Al pasar 'programada', el modelo ejecutará la limpieza de la descripción
        if ($id && $this->modelo->cambiarEstado($id, 'programada')) {
            $_SESSION['alerta'] = 'Sesión reactivada. Se ha removido el motivo de cancelación.';

            if (property_exists($this, 'acciones')) {
                $this->acciones->registrarAccion("Reactivó la sesión ID $id y limpió el motivo.");
            }
        } else {
            $_SESSION['error'] = 'No se pudo reactivar la sesión.';
        }

        return $response->withHeader('Location', '/sesiones')->withStatus(302);
    }
}
