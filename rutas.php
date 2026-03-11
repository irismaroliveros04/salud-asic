<?php

use SaludAsic\Controllers\LoginController;
use Slim\Factory\AppFactory;
use SaludAsic\Controllers\DashboardController;
use SaludAsic\Controllers\UsuarioController;
use SaludAsic\Controllers\HistorialController;
use SaludAsic\Controllers\MedicamentoController;
use SaludAsic\Controllers\PacientesController;
use SaludAsic\Controllers\CardiovascularController;
use SaludAsic\Controllers\SesionesController;
use SaludAsic\Controllers\ComplicacionesController;
use SaludAsic\Controllers\CronicasController;
use SaludAsic\Controllers\RiesgoController;
use SaludAsic\Controllers\TotalController;
use SaludAsic\Controllers\RenalController;
use SaludAsic\Controllers\SaludRespiratoriaController;
use SaludAsic\Controllers\ConsolidadoCardioController;
use SaludAsic\Controllers\DialisisController;
use SaludAsic\Controllers\NumPacientesCensoController;
use SaludAsic\Controllers\PerfilController;
use SaludAsic\Controllers\ConsolidadoRenalController;
use SaludAsic\Controllers\CausaController;
use SaludAsic\Controllers\ConsultaResController;
use SaludAsic\Controllers\IngresoController;
use SaludAsic\Controllers\EgresoController;
use SaludAsic\Controllers\ConsolidadoSaludRespiratoriaController;
use SaludAsic\Middleware\AuthMiddleware;
use SaludAsic\Middleware\GuestMiddleware;


$app = AppFactory::create();


$app->addErrorMiddleware(true, true, true);


$app->group('', function ($group) {
  $group->get('/login', [LoginController::class, 'login']);
  $group->redirect('/', '/login', 301);
  $group->post('/login', [LoginController::class, 'iniciarSesion']);
})->add(new GuestMiddleware());

$app->group('', function ($group) {
  $group->get('/dashboard', [DashboardController::class, 'index']);
  $group->get('/cerrar-sesion', [LoginController::class, 'cerrarSesion']);

  //Usuarios
  $group->get('/usuarios', [UsuarioController::class, 'index']);
  $group->get('/usuarios/nuevo', [UsuarioController::class, 'nuevo']);
  $group->post('/usuarios/nuevo', [UsuarioController::class, 'guardar']);
  $group->get('/usuarios/editar/{id}', [UsuarioController::class, 'editar']);
  $group->post('/usuarios/editar/{id}', [UsuarioController::class, 'actualizar']);
  $group->get('/usuarios/activar/{id}', [UsuarioController::class, 'activar']);
  $group->get('/usuarios/desactivar/{id}', [UsuarioController::class, 'desactivar']);
  $group->get('/usuarios/reportes', [UsuarioController::class, 'reportesVista']);


  //Historial
  $group->get('/historial', [HistorialController::class, 'index']);
  $group->get('/historial/reporte', [HistorialController::class, 'reportesVista']);


  //Medicamento
  $group->get('/medicamentos', [MedicamentoController::class, 'index']);
  $group->get('/medicamentos/nuevo', [MedicamentoController::class, 'nuevo']);
  $group->post('/medicamentos/nuevo', [MedicamentoController::class, 'guardar']);
  $group->get('/medicamentos/editar/{id}', [MedicamentoController::class, 'editar']);
  $group->post('/medicamentos/editar/{id}', [MedicamentoController::class, 'actualizar']);
  $group->post('/medicamentos/buscar-paciente', [MedicamentoController::class, 'buscarPaciente']);
  $group->get('/medicamentos/reportes', [MedicamentoController::class, 'reportesVista']);


  //Sesiones Educativas 
  $group->get('/sesiones', [SesionesController::class, 'index']);
  $group->get('/sesiones/nuevo', [SesionesController::class, 'nuevo']);
  $group->post('/sesiones/nuevo', [SesionesController::class, 'guardar']);
  $group->get('/sesiones/editar/{id}', [SesionesController::class, 'editar']);
  $group->post('/sesiones/editar/{id}', [SesionesController::class, 'actualizar']);
  $group->get('/sesiones/reporte', [SesionesController::class, 'reportesSesionesEducativas']);
  $group->post('/sesiones/cancelar', [SesionesController::class, 'cancelar']);
  $group->get('/sesiones/activar/{id}', [SesionesController::class, 'activar']);

  //Pacientes
  $group->get('/pacientes', [PacientesController::class, 'index']);
  $group->get('/pacientes/nuevo', [PacientesController::class, 'nuevo']);
  $group->post('/pacientes/nuevo', [PacientesController::class, 'guardar']);
  $group->get('/pacientes/editar/{id}', [PacientesController::class, 'editar']);
  $group->post('/pacientes/editar/{id}', [PacientesController::class, 'actualizar']);
  $group->get('/pacientes/reporte', [PacientesController::class, 'reportesVista']);
  $group->post('/pacientes/buscar-cedula', [PacientesController::class, 'buscarCedula']);



  //Cardiovascular
  $group->get('/cardiovascular', [CardiovascularController::class, 'index']);
  $group->get('/cardiovascular/nuevo', [CardiovascularController::class, 'nuevo']);
  $group->post('/cardiovascular/nuevo', [CardiovascularController::class, 'guardar']);
  $group->get('/cardiovascular/editar/{id}', [CardiovascularController::class, 'editar']);
  $group->post('/cardiovascular/editar/{id}', [CardiovascularController::class, 'actualizar']);
  $group->get('/cardiovascular/reportes', [CardiovascularController::class, 'reportesCardiovascular']);
    // Consolidado cardio
  $group->get('/cardiovascular/consolidado', [ConsolidadoCardioController::class, 'paginaConsolidado']);
  $group->get('/cardiovascular/consolidado/descargar', [ConsolidadoCardioController::class, 'generarExcel']);

  //Complicaciones 

  $group->get('/complicaciones', [ComplicacionesController::class, 'index']);
  $group->get('/complicaciones/nuevo', [ComplicacionesController::class, 'nuevo']);
  $group->post('/complicaciones/nuevo', [ComplicacionesController::class, 'guardar']);
  $group->get('/complicaciones/editar/{id}', [ComplicacionesController::class, 'editar']);
  $group->post('/complicaciones/editar/{id}', [ComplicacionesController::class, 'actualizar']);

  //Cronicas 

  $group->get('/cronicas', [CronicasController::class, 'index']);
  $group->get('/cronicas/nuevo', [CronicasController::class, 'nuevo']);
  $group->post('/cronicas/nuevo', [CronicasController::class, 'guardar']);
  $group->get('/cronicas/editar/{id}', [CronicasController::class, 'editar']);
  $group->post('/cronicas/editar/{id}', [CronicasController::class, 'actualizar']);


  //Riegos 

  $group->get('/riesgo', [RiesgoController::class, 'index']);
  $group->get('/riesgo/nuevo', [RiesgoController::class, 'nuevo']);
  $group->post('/riesgo/nuevo', [RiesgoController::class, 'guardar']);
  $group->get('/riesgo/editar/{id}', [RiesgoController::class, 'editar']);
  $group->post('/riesgo/editar/{id}', [RiesgoController::class, 'actualizar']);

  //Total

  $group->get('/total', [TotalController::class, 'index']);
  $group->get('/total/nuevo', [TotalController::class, 'nuevo']);
  $group->post('/total/nuevo', [TotalController::class, 'guardar']);
  $group->get('/total/editar/{id}', [TotalController::class, 'editar']);
  $group->post('/total/editar/{id}', [TotalController::class, 'actualizar']);

  //Renal

  $group->get('/renal', [RenalController::class, 'index']);
  $group->get('/renal/nuevo', [RenalController::class, 'nuevo']);
  $group->post('/renal/nuevo', [RenalController::class, 'guardar']);
  $group->get('/renal/editar/{id}', [RenalController::class, 'editar']);
  $group->post('/renal/editar/{id}', [RenalController::class, 'actualizar']);
  $group->get('/renal/reportes', [RenalController::class, 'reportesRenal']);
  // Consolidado renal
  $group->get('/renal/consolidado', [ConsolidadoRenalController::class, 'paginaConsolidado']);       // Página con filtros
  $group->get('/renal/consolidado/excel', [ConsolidadoRenalController::class, 'generarExcel']);     // Descargar Excel
  $group->get('/renal/consolidado/reporte', [ConsolidadoRenalController::class, 'reporte']);       // Vista interna del reporte



  //Salud respiratoria 
  $group->get('/salud_respiratoria', [SaludRespiratoriaController::class, 'index']);
  $group->get('/salud_respiratoria/nuevo', [SaludRespiratoriaController::class, 'nuevo']);
  $group->post('/salud_respiratoria/guardar', [SaludRespiratoriaController::class, 'guardar']);
  $group->get('/salud_respiratoria/editar/{id}', [SaludRespiratoriaController::class, 'editar']);
  $group->post('/salud_respiratoria/editar/{id}', [SaludRespiratoriaController::class, 'actualizar']);
  $group->get('/salud_respiratoria/reportes', [SaludRespiratoriaController::class, 'reportesSaludRespiratoria']);
// Consolidados Salud Respiratoria
$group->get('/salud_respiratoria/consolidado', [ConsolidadoSaludRespiratoriaController::class, 'paginaConsolidado']);

// Descargar reporte Excel Salud Respiratoria
$group->get('/salud_respiratoria/consolidado/descargar', [ConsolidadoSaludRespiratoriaController::class, 'generarExcel']);

  //Dialisis 

  $group->get('/dialisis', [DialisisController::class, 'index']);
  $group->get('/dialisis/nuevo', [DialisisController::class, 'nuevo']);
  $group->post('/dialisis/nuevo', [DialisisController::class, 'guardar']);
  $group->get('/dialisis/editar/{id}', [DialisisController::class, 'editar']);
  $group->post('/dialisis/editar/{id}', [DialisisController::class, 'actualizar']);


  // NumPacientesCenso
  $group->get('/num_pacientes_censo', [NumPacientesCensoController::class, 'index']);
  $group->get('/num_pacientes_censo/nuevo', [NumPacientesCensoController::class, 'nuevo']);
  $group->post('/num_pacientes_censo/nuevo', [NumPacientesCensoController::class, 'guardar']);
  $group->get('/num_pacientes_censo/editar/{id}', [NumPacientesCensoController::class, 'editar']);
  $group->post('/num_pacientes_censo/editar/{id}', [NumPacientesCensoController::class, 'actualizar']);

  // Perfil del usuario
  $group->get('/perfil', [PerfilController::class, 'editar']);
  $group->post('/perfil', [PerfilController::class, 'actualizar']);

  // Consultas Respiratoria 
  $group->get('/consulta_res', [ConsultaResController::class, 'index']);
  $group->get('/consulta_res/nuevo', [ConsultaResController::class, 'nuevo']);
  $group->post('/consulta_res/nuevo', [ConsultaResController::class, 'guardar']);
  $group->get('/consulta_res/editar/{id}', [ConsultaResController::class, 'editar']);
  $group->post('/consulta_res/editar/{id}', [ConsultaResController::class, 'actualizar']);

  // Ingreso
  $group->get('/ingreso', [IngresoController::class, 'index']);
  $group->get('/ingreso/nuevo', [IngresoController::class, 'nuevo']);
  $group->post('/ingreso/nuevo', [IngresoController::class, 'guardar']);
  $group->get('/ingreso/editar/{id}', [IngresoController::class, 'editar']);
  $group->post('/ingreso/editar/{id}', [IngresoController::class, 'actualizar']);

  //Egreso

  $group->get('/egreso', [EgresoController::class, 'index']);
  $group->get('/egreso/nuevo', [EgresoController::class, 'nuevo']);
  $group->post('/egreso/nuevo', [EgresoController::class, 'guardar']);
  $group->get('/egreso/editar/{id}', [EgresoController::class, 'editar']);
  $group->post('/egreso/editar/{id}', [EgresoController::class, 'actualizar']);



  // Causa

  $group->get('/causas', [CausaController::class, 'index']);
  $group->get('/causas/nuevo', [CausaController::class, 'nuevo']);
  $group->post('/causas/nuevo', [CausaController::class, 'guardar']);
  $group->get('/causas/editar/{id}', [CausaController::class, 'editar']);
  $group->post('/causas/editar/{id}', [CausaController::class, 'actualizar']);
})->add(new AuthMiddleware());


$app->run();
