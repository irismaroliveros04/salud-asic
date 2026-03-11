<?php

namespace SaludAsic\Controllers;

use SaludAsic\Models\Historial;

class HistorialController extends Controller

{
    public $modelo;
    public function __construct()

    {
        parent::__construct();
        if (!tienePermiso('historial')) {
            header('Location: /dashboard');
            exit;
        }

        $this->renderer->setLayout('layout.php');
        $this->modelo = new Historial();
    }

    public function index($request, $response)
    {

        $lista = $this->modelo->todos();
        return $this->renderer->render($response, 'historial/lista.php', [
            'title' => 'Historial de acciones',
            'lista' => $lista,



        ]);
    }

    public function reportesVista($request, $response)
    {
        $historial = $this->modelo->todosConFiltros($_GET);

        return $this->renderer->render($response, 'historial/reporte.php', [
            'title'     => 'Reporte de Historial de Usuarios',
            'historial' => $historial
        ]);
    }
}
