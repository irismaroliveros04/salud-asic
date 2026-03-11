<?php
namespace SaludAsic\Controllers;

use SaludAsic\Models\SaludRespiratoria;

class ConsolidadoSaludRespiratoriaController extends Controller
{
    public function generarExcel($request, $response, $args)
    {
        $fechaInicio  = $_GET['fecha_inicio'] ?? null;
        $fechaFin     = $_GET['fecha_fin'] ?? null;
        $fechaReporte = date('d-m-Y');

        $respiratoria = new SaludRespiratoria();

        $consultas = $respiratoria->consultasRangoFechas($fechaInicio, $fechaFin);
        $ingresos  = $respiratoria->ingresosRangoFechas($fechaInicio, $fechaFin);
        $egresos   = $respiratoria->egresosRangoFechas($fechaInicio, $fechaFin);

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"Consolidado_Salud_Respiratoria.xls\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<table border='1'>";
        echo "<tr><th colspan='20'>REPORTE CONSOLIDADO SALUD RESPIRATORIA</th></tr>";
        echo "<tr><td colspan='20'>Fecha de descarga: {$fechaReporte}</td></tr>";
        echo "<tr><td colspan='20'>Rango de fechas: {$fechaInicio} a {$fechaFin}</td></tr>";
        echo "<tr></tr>";

        $modulos = [
            'CONSULTAS' => $consultas,
            'INGRESOS'  => $ingresos,
            'EGRESOS'   => $egresos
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

    public function paginaConsolidado($request, $response, $args)
    {
        $fechaInicio = $_GET['fecha_inicio'] ?? '';
        $fechaFin    = $_GET['fecha_fin'] ?? '';

        return $this->renderer->render($response, 'salud_respiratoria/consolidado.php', [
            'fecha_inicio' => $fechaInicio,
            'fecha_fin'    => $fechaFin
        ]);
    }

    public function reporte()
    {
        $fechaInicio = $_GET['fecha_inicio'] ?? null;
        $fechaFin    = $_GET['fecha_fin'] ?? null;

        $respiratoria = new SaludRespiratoria();
        $consultas = $respiratoria->consultasRangoFechas($fechaInicio, $fechaFin);
        $ingresos  = $respiratoria->ingresosRangoFechas($fechaInicio, $fechaFin);
        $egresos   = $respiratoria->egresosRangoFechas($fechaInicio, $fechaFin);

        require __DIR__ . '/../Views/reportes/consolidado_salud_respiratoria.php';
    }
}
