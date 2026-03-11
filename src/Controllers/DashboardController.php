<?php 

namespace SaludAsic\Controllers;

use SaludAsic\Models\Pacientes;
use SaludAsic\Models\Usuario;
use SaludAsic\Models\Medicamento;
use SaludAsic\Models\Sesiones;


class DashboardController extends Controller{

    public function index($request, $response) {

        

        $this->renderer->setLayout('layout.php');



        // Crear instancias de los modelos
        $pacientesModel = new Pacientes();
         $usuariosModel = new Usuario();
        $medicamentosModel = new Medicamento();
        $sesionesModel = new Sesiones();

         // Obtener totales
        $totalPacientes = $pacientesModel->totalPacientes();
        $totalUsuario = $usuariosModel->totalUsuarios();
        $totalMedicamento = $medicamentosModel->totalMedicamentos();
        $totalSesiones = $sesionesModel->totalSesiones();

        return $this->renderer->render($response, 'dashboard.php', [
            'title' => 'Dashboard',
            'totalPacientes' => $totalPacientes,
            'totalUsuarios' => $totalUsuario,
            'totalMedicamentos' => $totalMedicamento,
            'totalSesiones' => $totalSesiones
        ]);


    }
}


