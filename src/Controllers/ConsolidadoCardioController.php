<?php
namespace SaludAsic\Controllers;

use SaludAsic\Models\Complicaciones;
use SaludAsic\Models\Cronicas;
use SaludAsic\Models\Riesgo;
use SaludAsic\Models\Total;

class ConsolidadoCardioController extends Controller
{
    public function generarExcel($request, $response, $args)
    {
        $fechaInicio = $_GET['fecha_inicio'] ?? null;
        $fechaFin = $_GET['fecha_fin'] ?? null;
        $fechaReporte = date('d-m-Y'); // Fecha de descarga

        $otras = (new Complicaciones())->todosRangoFechas($fechaInicio, $fechaFin);
        $cronicas = (new Cronicas())->todosRangoFechas($fechaInicio, $fechaFin);
        $riesgo = (new Riesgo())->todosRangoFechas($fechaInicio, $fechaFin);
        $total = (new Total())->todosRangoFechas($fechaInicio, $fechaFin);

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"Consolidado_Cardiovascular.xls\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<table border='1'>";
        echo "<tr><th colspan='20'>REPORTE CONSOLIDADO CARDIOVASCULAR</th></tr>";
        echo "<tr><td colspan='20'>Fecha de descarga: {$fechaReporte}</td></tr>";
        echo "<tr><td colspan='20'>Rango de fechas: {$fechaInicio} a {$fechaFin}</td></tr>";
        echo "<tr></tr>";

        $modulos = [
            'OTRAS COMPLICACIONES' => $otras,
            'COMPLICACIONES CRÓNICAS' => $cronicas,
            'ALTO RIESGO HTA' => $riesgo,
            'OTROS TOTAL CARDIO' => $total
        ];

        foreach ($modulos as $titulo => $datos) {
            if (empty($datos)) continue;

            // Título del módulo
            echo "<tr><th colspan='20'>{$titulo}</th></tr>";

            // Encabezados con #
            echo "<tr><th>#</th>";
            foreach (array_keys($datos[0]) as $col) {
                echo "<th>{$col}</th>";
            }
            echo "</tr>";

            // Datos con índice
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
    $fechaFin = $_GET['fecha_fin'] ?? '';

    return $this->renderer->render($response, 'cardiovascular/consolidado.php', [
        'fecha_inicio' => $fechaInicio,
        'fecha_fin' => $fechaFin
    ]);
}

public function reporte()
    {
        // 1️⃣ Capturar fechas
        $fechaInicio = $_GET['fecha_inicio'] ?? null;
        $fechaFin    = $_GET['fecha_fin'] ?? null;

        // 2️⃣ Instanciar modelos
        $complicacionesModel = new Complicaciones();
        $cronicasModel       = new Cronicas();
        $riesgoModel         = new Riesgo();
        $totalModel          = new Total();

        // 3️⃣ Obtener datos
        $complicaciones = $complicacionesModel->todosRangoFechas($fechaInicio, $fechaFin);
        $cronicas       = $cronicasModel->todosRangoFechas($fechaInicio, $fechaFin);
        $riesgo         = $riesgoModel->todosRangoFechas($fechaInicio, $fechaFin);
        $totales        = $totalModel->todosRangoFechas($fechaInicio, $fechaFin);

        // 4️⃣ DEBUG OBLIGATORIO (TEMPORAL)
        /*
        echo "<pre>";
        echo "FECHAS:\n";
        var_dump($fechaInicio, $fechaFin);
        echo "\nCOMPLICACIONES:\n";
        print_r($complicaciones);
        echo "\nCRONICAS:\n";
        print_r($cronicas);
        echo "\nRIESGO:\n";
        print_r($riesgo);
        echo "\nTOTALES:\n";
        print_r($totales);
        exit;
        */

        // 5️⃣ Enviar a la vista
        require __DIR__ . '/../Views/reportes/consolidado_cardio.php';
    }
}

