<?php
$host = 'localhost';
$db   = 'salud_asic';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}


$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin    = $_GET['fecha_fin'] ?? '';
$hoy = date('Y-m-d');

if ($fecha_inicio > $hoy) {
    $fecha_inicio = $hoy;
}
if ($fecha_fin > $hoy) {
    $fecha_fin = $hoy;
}

$sql = "SELECT 
            p.cedula,
            p.nombre,
            p.apellido,
            p.sexo,
            TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
            c.diagnostico,
            c.tratamiento_actual,
            c.observacion,
            c.fecha
        FROM censo_salud_respiratoria c
        INNER JOIN censo_paciente p
            ON p.id = c.id_censo_paciente
        WHERE 1=1";

$params = [];

if ($fecha_inicio !== '' && $fecha_fin !== '') {
    $sql .= " AND c.fecha BETWEEN :fecha_inicio AND :fecha_fin";
    $params[':fecha_inicio'] = $fecha_inicio;
    $params[':fecha_fin']    = $fecha_fin;
}

$sql .= " ORDER BY c.fecha DESC, p.nombre ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registros = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte Salud Respiratoria</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="contenido-principal">

        <a href="/salud_respiratoria" class="reporte-btn reporte-btn--pdf" style="text-decoration:none;">
            <i class="fas fa-arrow-left"></i> Volver
        </a>

        <div class="reporte-pacientes">

            <h3 class="reporte-pacientes__titulo">Reporte del Programa Salud Respiratoria</h3>
            <?php $hoy = date('Y-m-d');?>
            <form method="GET" class="reporte-pacientes__filtros">

                <div class="reporte-campo">
                    <label>Fecha Inicio</label>
                    <input type="date" name="fecha_inicio" value="<?= htmlspecialchars($fecha_inicio) ?>">
                </div>

                <div class="reporte-campo">
                    <label>Fecha Fin</label>
                    <input type="date" name="fecha_fin" value="<?= htmlspecialchars($fecha_fin) ?>">
                </div>

                <div class="reporte-acciones">

                    <button class="reporte-btn reporte-btn--filtrar">
                        <i class="fas fa-filter"></i> Generar
                    </button>

                    <button type="button"
                        onclick="window.location='/salud_respiratoria/reportes'"
                        class="reporte-btn reporte-btn--limpiar">
                        <i class="fas fa-eraser"></i> Limpiar
                    </button>

                    <button type="button" onclick="generarPDF()" class="reporte-btn reporte-btn--pdf">
                        <i class="fas fa-file-pdf"></i> PDF
                    </button>

                    <button type="button" onclick="generarExcel()" class="reporte-btn"
                        style="background:#1D6F42;color:white;">
                        <i class="fas fa-file-excel"></i> Excel
                    </button>

                </div>
            </form>

            <table class="reporte-tabla" id="tablaRespiratoria">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Paciente</th>
                        <th>Sexo</th>
                        <th>Edad</th>
                        <th>Diagnóstico</th>
                        <th>Tratamiento</th>
                        <th>Observación</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['cedula']) ?></td>
                            <td><?= htmlspecialchars($r['nombre'] . ' ' . $r['apellido']) ?></td>
                            <td><?= htmlspecialchars($r['sexo']) ?></td>
                            <td><?= htmlspecialchars($r['edad']) ?></td>
                            <td><?= htmlspecialchars($r['diagnostico']) ?></td>
                            <td><?= htmlspecialchars($r['tratamiento_actual']) ?></td>
                            <td><?= htmlspecialchars($r['observacion']) ?></td>
                            <td><?= date('d/m/Y', strtotime($r['fecha'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </div>

    <script>
        function generarPDF() {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF('p', 'mm', 'letter');

            try {
                doc.addImage('/assets/img/membrete.png', 'PNG', 0, 0, 216, 35);
            } catch (e) {}

            doc.setFontSize(9);
            const ahora = new Date();
            doc.text(
                `Fecha de descarga: ${ahora.toLocaleDateString()} | Hora: ${ahora.toLocaleTimeString()}`,
                14, 42
            );

            doc.autoTable({
                html: '#tablaRespiratoria',
                startY: 48,
                theme: 'grid',
                styles: {
                    fontSize: 8
                },
                headStyles: {
                    fillColor: [29, 111, 66]
                }
            });

            doc.save('reporte_salud_respiratoria.pdf');
        }

        function generarExcel() {
            const table = document.getElementById("tablaRespiratoria");
            const wb = XLSX.utils.table_to_book(table, {
                sheet: "Respiratoria"
            });
            XLSX.writeFile(wb, 'reporte_salud_respiratoria.xlsx');
        }
    </script>

</body>

</html>