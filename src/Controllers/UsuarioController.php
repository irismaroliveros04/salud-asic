<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Usuario;

class UsuarioController extends Controller


{
    public $modelo;
    public function __construct()

    {
        parent::__construct();

        if (!tienePermiso('usuarios')) {
            header('Location: /dashboard');
            exit;
        }


        $this->renderer->setLayout('layout.php');
        $this->modelo = new Usuario();
    }

    public function index($request, $response)
    {
        $auth = $this->verificarAutenticacion($response);
        if ($auth) return $auth;

        $lista = $this->modelo->todos();
        $alerta = $_SESSION['alerta'] ?? '';
        unset($_SESSION['alerta']);

        $response = $this->respuestaSinCache($response);

        return $this->renderer->render($response, 'usuarios/lista.php', [
            'title' => 'Lista de usuarios',
            'lista' => $lista,
            'alerta' => $alerta
        ]);
    }

    public function nuevo($request, $response)
    {
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);

        $old = $_SESSION['old'] ?? [];
        unset($_SESSION['old']);
        return $this->renderer->render($response, 'usuarios/crear.php', [
            'title' => 'Agregar nuevo usuario',
            'roles' => roles(),
            'error' => $error,
            'old' => $old



        ]);
    }

    public function guardar($request, $response)
    {


        $data = $request->getParsedBody();
        $emptyFields = array_filter($data, fn($v) => empty($v));



        // Valida que no hay campos vacios
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor rellene todos los campos';
            $_SESSION['old'] = $data;


            return $response->withHeader('Location', '/usuarios/nuevo')->withStatus(302);
        }

        if ($data['usuario_clave_1'] != $data['usuario_clave_2']) {
            $_SESSION['error'] = 'Las contraseña no coinciden. ';
            $_SESSION['old'] = $data;

            return $response->withHeader('Location', '/usuarios/nuevo')->withStatus(302);
        }

        $correo = strtolower($data['correo']);
        //Valida si el correo ya esta registrado
        if ($this->modelo->correoExiste($correo)) {
            $_SESSION['error'] = 'El correo ya esta registrado. ';
            $_SESSION['old'] = $data;

            return $response->withHeader('Location', '/usuarios/nuevo')->withStatus(302);
        }
        // Valida si la cedula ya esta registrada
        if ($this->modelo->cedulaExiste($data['cedula'])) {
            $_SESSION['error'] = 'La cédula ya está registrada.';
            $_SESSION['old'] = $data;





            return $response->withHeader('Location', '/usuarios/nuevo')->withStatus(302);
        }

        if ($this->modelo->telefonoExiste($data['usuario_telefono'])) {
            $_SESSION['error'] = 'El número de teléfono ya está registrado.';
            $_SESSION['old'] = $data;

            return $response->withHeader('Location', '/usuarios/nuevo')->withStatus(302);
        }


        $validatedData = [
            'cedula' => $data['cedula'],
            'nombre' => strtolower($data['usuario_nombre']),
            'apellido' => strtolower($data['usuario_apellido']),
            'telefono' => $data['usuario_telefono'],
            'correo' => $correo,
            'clave' => password_hash($data['usuario_clave_1'], PASSWORD_DEFAULT),
            'rol' => strtolower($data['usuario_privilegio']),

        ];



        $resultado = $this->modelo->insertar($validatedData);
        if ($resultado == false) {
            $_SESSION['error'] = 'Error al insertar el usuario';
            $_SESSION['old'] = $data;

            return $response->withHeader('Location', '/usuarios/nuevo')->withStatus(302);
        }

        $_SESSION['alerta'] = 'Se ha creado un usuario exitosamente';
        $this->acciones->registrarAccion('Creo un nuevo usuario ID ' . $resultado);

        return $response->withHeader('Location', '/usuarios')->withStatus(302);
    }

    public function editar($request, $response, $args)
    {
        $id = $args['id'];
        if ($id == $_SESSION['usuario_id']) {
            return $response->withStatus(403);
        }

        $data = $this->modelo->uno($id);
        $error = $_SESSION['error'] ?? '';
        unset($_SESSION['error']);
        return $this->renderer->render($response, 'usuarios/editar.php', [
            'title' => 'Editar usuario',
            'roles' => roles(),
            'error' => $error,
            'id' => $id,
            'data' => $data
        ]);
    }

    public function actualizar($request, $response, $args)
    {
        $id = $args['id'];
        if ($id == $_SESSION['usuario_id']) {
            return $response->withStatus(403);
        }
        $data = $request->getParsedBody();
        $emptyFields = array_filter($data, fn($v) => empty($v));

        //Valida que no hay campos vacios
        if (!empty($emptyFields)) {
            $_SESSION['error'] = 'Por favor rellene todos los campos. ';
            return $response->withHeader('Location', '/usuarios/editar/' . $id)->withStatus(302);
        }

        $correo = strtolower($data['correo']);
        // Valida si el correo ya esta registrado en otro usuario
        if ($this->modelo->correoExiste($correo, $id)) {
            $_SESSION['error'] = 'El correo ya está registrado.';
            return $response->withHeader('Location', '/usuarios/editar/' . $id)->withStatus(302);
        }

        // Valida si la cedula ya esta registrada en otro usuario
        if ($this->modelo->cedulaExiste($data['cedula'], $id)) {
            $_SESSION['error'] = 'La cédula ya está registrada.';


            return $response->withHeader('Location', '/usuarios/editar/' . $id)->withStatus(302);
        }
        // Valida si ya el telefono ya esta registrada en otro usuario
        if ($this->modelo->telefonoExiste($data['usuario_telefono'], $id)) {
            $_SESSION['error'] = 'El telefono ya está registrada.';


            return $response->withHeader('Location', '/usuarios/editar/' . $id)->withStatus(302);
        }

        $validatedData = [
            'cedula' => $data['cedula'],
            'nombre' => strtolower($data['usuario_nombre']),
            'apellido' => strtolower($data['usuario_apellido']),
            'telefono' => $data['usuario_telefono'],
            'correo' => $correo,
            'clave' => password_hash($data['usuario_clave_1'], PASSWORD_DEFAULT),
            'rol' => strtolower($data['usuario_privilegio']),

        ];



        $resultado = $this->modelo->actualizar($validatedData, $id);
        if (!$resultado) {
            $_SESSION['error'] = 'Error al editar el usuario. ';
            return $response->withHeader('Location', '/usuarios/editar' . $id->withStatus(302));
        }
        $_SESSION['alerta'] = 'Se ha editado un usuario exitosamente. ';
        $this->acciones->registrarAccion('Editó al usuario ID ' . $id);
        return $response->withHeader('Location', '/usuarios')->withStatus(302);
    }

    public function activar($request, $response, $args)
    {
        $id = $args['id'];
        if ($id == $_SESSION['usuario_id']) {
            return $response->withStatus(403);
        }

        $resultado = $this->modelo->activar($id);

        if (!$resultado) {
            $_SESSION['error'] = 'Error al activar el usuario. ';
        } else {
            $_SESSION['alerta'] = 'Se ha activado un usuario exitosamente. ';
        }
        $this->acciones->registrarAccion('Cambió estado del usuario ID ' . $id . ' a activo');
        return $response->withHeader('Location', '/usuarios')->withStatus(302);
    }

    public function desactivar($request, $response, $args)
    {
        $id = $args['id'];
        if ($id == $_SESSION['usuario_id']) {
            return $response->withStatus(403);
        }

        $resultado = $this->modelo->desactivar($id);

        if (!$resultado) {
            $_SESSION['error'] = 'Error al desactivar el usuario. ';
        } else {
            $_SESSION['alerta'] = 'Se ha desactivado un usuario exitosamente. ';
        }
        $this->acciones->registrarAccion('Cambió estado del usuario ID ' . $id . ' a inactivo');

        return $response->withHeader('Location', '/usuarios')->withStatus(302);
    }

    public function reportesVista($request, $response)
    {
        // Obtenemos todos los filtros del GET
        $filtros = [
            'rol'          => $request->getQueryParams()['rol'] ?? '',
            'estado'       => $request->getQueryParams()['estado'] ?? '',
            'fecha_inicio' => $request->getQueryParams()['fecha_inicio'] ?? '',
            'fecha_fin'    => $request->getQueryParams()['fecha_fin'] ?? '',
        ];

        // Llamamos al modelo para traer los usuarios filtrados
        $usuarios = $this->modelo->todosConFiltros($filtros);

        // Renderizamos la vista con los datos
        return $this->renderer->render($response, 'usuarios/reportes.php', [
            'title'    => 'Reporte de Usuarios',
            'usuarios' => $usuarios,
            'filtros'  => $filtros // pasamos los filtros para que la vista los mantenga en los inputs
        ]);
    }



    public function logout($request, $response)
    {
        session_unset();
        session_destroy();

        $response = $this->respuestaSinCache($response);

        return $response->withHeader('Location', '/login')->withStatus(302);
    }
}
