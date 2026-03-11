<?php
namespace SaludAsic\Controllers;

use SaludAsic\Models\Renal;

class ConsolidadoRenalController extends Controller
{
    // Generar Excel del consolidado renal
    public function generarExcel($request, $response, $args)
    {
        $fechaInicio = $_GET['fecha_inicio'] ?? null;
        $fechaFin    = $_GET['fecha_fin'] ?? null;
        $fechaReporte = date('d-m-Y');

        $renal = new Renal();
        $dialisis = $renal->peritonealTodosRangoFechas($fechaInicio, $fechaFin);
        $censo    = $renal->numPacientesTodosRangoFechas($fechaInicio, $fechaFin);
        $causas   = $renal->causasTodosRangoFechas($fechaInicio, $fechaFin);

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"Consolidado_Renal.xls\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<table border='1'>";
        echo "<tr><th colspan='20'>REPORTE CONSOLIDADO RENAL</th></tr>";
        echo "<tr><td colspan='20'>Fecha de descarga: {$fechaReporte}</td></tr>";
        echo "<tr><td colspan='20'>Rango de fechas: {$fechaInicio} a {$fechaFin}</td></tr>";
        echo "<tr></tr>";

        $modulos = [
            'DIÁLISIS PERITONEAL' => $dialisis,
            'NÚMERO DE PACIENTES (CENSO)' => $censo,
            'CAUSAS' => $causas
        ];

        foreach ($modulos as $titulo => $datos) {
            if (empty($datos)) continue;

            echo "<tr><th colspan='20'>{$titulo}</th></tr>";

            echo "<tr><th>#</th>";
            foreach (array_keys($datos[0]) as $col) {
                echo "<th>{$col}</th>";
            }
            echo "</tr>";

            foreach ($datos as $idx => $registro) {
                echo "<tr><td>" . ($idx + 1) . "</td>";
                foreach ($registro as $valor) {
                    echo "<td>{$valor}</td>";
                }
                echo "</tr>";
            }

            echo "<tr></tr>";
        }

        echo "</table>";
        exit;
    }

    // Vista de consolidado renal
    public function paginaConsolidado($request, $response, $args)
    {
        $fechaInicio = $_GET['fecha_inicio'] ?? '';
        $fechaFin    = $_GET['fecha_fin'] ?? '';

        return $this->renderer->render($response, 'renal/consolidado.php', [
            'fecha_inicio' => $fechaInicio,
            'fecha_fin'    => $fechaFin
        ]);
    }

    // Función de reporte dentro de la app
    public function reporte()
    {
        $fechaInicio = $_GET['fecha_inicio'] ?? null;
        $fechaFin    = $_GET['fecha_fin'] ?? null;

        $renal = new Renal();
        $dialisis = $renal->peritonealTodosRangoFechas($fechaInicio, $fechaFin);
        $censo    = $renal->numPacientesTodosRangoFechas($fechaInicio, $fechaFin);
        $causas   = $renal->causasTodosRangoFechas($fechaInicio, $fechaFin);

        require __DIR__ . '/../Views/reportes/consolidado_renal.php';
    }
}
