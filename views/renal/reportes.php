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

/* =======================
   FILTROS
======================= */
$fecha_ingreso = $_GET['fecha_ingreso'] ?? '';
$tipo_dialisis = $_GET['tipo_dialisis'] ?? '';
$etiologia     = $_GET['etiologia'] ?? '';

$sql = "SELECT 
            p.cedula,
            p.nombre,
            p.apellido,
            p.sexo,
            TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
            c.tipo_dialisis,
            c.etiologia,
            c.fecha_ingreso,
            c.fecha_egreso,
            c.causa_egreso
        FROM censo_renal c
        INNER JOIN censo_paciente p
            ON p.id = c.id_censo_paciente
        WHERE 1=1";

$params = [];

if ($tipo_dialisis !== '') {
    $sql .= " AND c.tipo_dialisis = :tipo_dialisis";
    $params[':tipo_dialisis'] = strtolower($tipo_dialisis);
}

if ($etiologia !== '') {
    $sql .= " AND c.etiologia = :etiologia";
    $params[':etiologia'] = strtolower($etiologia);
}

if ($fecha_ingreso !== '') {
    $sql .= " AND c.fecha_ingreso = :fecha_ingreso";
    $params[':fecha_ingreso'] = $fecha_ingreso;
}

$sql .= " ORDER BY c.fecha_ingreso DESC, p.nombre ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registros = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte Renal</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <div class="contenido-principal">

        <a href="/renal" class="reporte-btn reporte-btn--pdf" style="text-decoration:none;">
            <i class="fas fa-arrow-left"></i> Volver
        </a>

        <div class="reporte-pacientes">

            <h3 class="reporte-pacientes__titulo">Reporte del Programa Renal</h3>

            <form method="GET" class="reporte-pacientes__filtros">

                <div class="reporte-campo">
                    <label>Fecha de Ingreso</label>
                    <input type="date" name="fecha_ingreso"  value="<?= htmlspecialchars($fecha_ingreso) ?>">
                </div>

                <div class="reporte-campo">
                    <label>Tipo de Diálisis</label>
                    <select name="tipo_dialisis" class="form-control">
                        <option value="">Todas</option>
                        <option value="hemodialisis" <?= $tipo_dialisis == 'hemodialisis' ? 'selected' : '' ?>>Hemodiálisis</option>
                        <option value="peritoneal" <?= $tipo_dialisis == 'peritoneal' ? 'selected' : '' ?>>Peritoneal</option>
                    </select>
                </div>

                <div class="reporte-acciones">
                    <button class="reporte-btn reporte-btn--filtrar">
                        <i class="fas fa-filter"></i> Generar
                    </button>

                    <button type="button"
                        onclick="window.location='/renal/reportes'"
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

            <table class="reporte-tabla" id="tablaRenal">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Paciente</th>
                        <th>Sexo</th>
                        <th>Edad</th>
                        <th>Tipo Diálisis</th>
                        <th>Etiología</th>
                        <th>Fecha Ingreso</th>
                        <th>Fecha Egreso</th>
                        <th>Causa Egreso</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['cedula']) ?></td>
                            <td><?= htmlspecialchars($r['nombre'] . ' ' . $r['apellido']) ?></td>
                            <td><?= htmlspecialchars($r['sexo']) ?></td>
                            <td><?= htmlspecialchars($r['edad']) ?></td>
                            <td><?= htmlspecialchars($r['tipo_dialisis']) ?></td>
                            <td><?= htmlspecialchars($r['etiologia']) ?></td>
                            <td><?= date('d/m/Y', strtotime($r['fecha_ingreso'])) ?></td>
                            <td><?= $r['fecha_egreso'] ? date('d/m/Y', strtotime($r['fecha_egreso'])) : '-' ?></td>
                            <td><?= htmlspecialchars($r['causa_egreso']) ?></td>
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

            // MEMBRETE
            try {
                doc.addImage('/assets/img/membrete.png', 'PNG', 0, 0, 216, 35);
            } catch (e) {}

            // FECHA Y HORA
            doc.setFontSize(9);
            const ahora = new Date();
            doc.text(
                `Fecha de descarga: ${ahora.toLocaleDateString()} | Hora: ${ahora.toLocaleTimeString()}`,
                14, 42
            );

            doc.autoTable({
                html: '#tablaRenal',
                startY: 48,
                theme: 'grid',
                styles: {
                    fontSize: 8
                },
                headStyles: {
                    fillColor: [29, 111, 66]
                }
            });

            doc.save('reporte_renal.pdf');
        }

        function generarExcel() {
            const table = document.getElementById("tablaRenal");
            const wb = XLSX.utils.table_to_book(table, {
                sheet: "Renal"
            });
            XLSX.writeFile(wb, 'reporte_renal.xlsx');
        }
    </script>

</body>

</html>