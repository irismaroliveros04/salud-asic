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
$fecha        = $_GET['fecha'] ?? '';
$centro       = $_GET['centro_salud'] ?? '';
$clasificacion = $_GET['clasificacion_hta'] ?? '';

$sql = "SELECT 
            p.cedula,
            p.nombre,
            p.apellido,
            p.sexo,
            TIMESTAMPDIFF(YEAR, p.fecha_nacimiento, CURDATE()) AS edad,
            c.clasificacion_hta,
            c.centro_salud,
            c.medicamentos,
            c.dosis,
            c.fecha
        FROM censo_cardiovascular c
        INNER JOIN censo_paciente p
            ON p.id = c.id_censo_paciente
        WHERE 1=1";

$params = [];

if ($centro !== '') {
    $sql .= " AND c.centro_salud = :centro";
    $params[':centro'] = $centro;
}

if ($clasificacion !== '') {
    $sql .= " AND c.clasificacion_hta = :clasificacion";
    $params[':clasificacion'] = $clasificacion;
}

if ($fecha !== '') {
    $sql .= " AND c.fecha = :fecha";
    $params[':fecha'] = $fecha;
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
    <title>Reporte Cardiovascular</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<div class="contenido-principal">

    <a href="/cardiovascular" class="reporte-btn reporte-btn--pdf" style="text-decoration:none;">
        <i class="fas fa-arrow-left"></i> Volver
    </a>

    <div class="reporte-pacientes">

        <h3 class="reporte-pacientes__titulo">Reporte del Programa Cardiovascular</h3>

        <form method="GET" class="reporte-pacientes__filtros">

            <div class="reporte-campo">
                <label>Fecha</label>
                <input type="date" name="fecha" value="<?= htmlspecialchars($fecha) ?>">
            </div>

            <div class="reporte-campo">
                <label>Centro de Salud</label>
                <select name="centro_salud">
                    <option value="">Todos</option>
                    <option value="hospital" <?= $centro=='hospital'?'selected':'' ?>>H.S.A.D.</option>
                    <option value="amb_pachico" <?= $centro=='amb_pachico'?'selected':'' ?>>AMB. PACHICO</option>
                    <option value="amb_charallave" <?= $centro=='amb_charallave'?'selected':'' ?>>AMB. CHARALLAVE</option>
                </select>
            </div>

            <div class="reporte-campo">
                <label>Clasificación HTA</label>
                <select name="clasificacion_hta">
                    <option value="">Todas</option>
                    <option value="estadio_uno" <?= $clasificacion=='estadio_uno'?'selected':'' ?>>HTA I</option>
                    <option value="estadio_dos" <?= $clasificacion=='estadio_dos'?'selected':'' ?>>HTA II</option>
                </select>
            </div>

            <div class="reporte-acciones">
                <button class="reporte-btn reporte-btn--filtrar">
                    <i class="fas fa-filter"></i> Generar
                </button>

                <button type="button"
                        onclick="window.location='/cardiovascular/reporte'"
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

        <table class="reporte-tabla" id="tablaCardio">
            <thead>
                <tr>
                    <th>Cédula</th>
                    <th>Paciente</th>
                    <th>Sexo</th>
                    <th>Edad</th>
                    <th>HTA</th>
                    <th>Centro</th>
                    <th>Medicamento</th>
                    <th>Dosis</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['cedula']) ?></td>
                    <td><?= htmlspecialchars($r['nombre'].' '.$r['apellido']) ?></td>
                    <td><?= htmlspecialchars($r['sexo']) ?></td>
                    <td><?= htmlspecialchars($r['edad']) ?></td>
                    <td><?= htmlspecialchars($r['clasificacion_hta']) ?></td>
                    <td><?= htmlspecialchars($r['centro_salud']) ?></td>
                    <td><?= htmlspecialchars($r['medicamentos']) ?></td>
                    <td><?= htmlspecialchars($r['dosis']) ?></td>
                    <td><?= date('d/m/Y', strtotime($r['fecha'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<script>
function generarPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p', 'mm', 'letter');

    // MEMBRETE
    try {
        doc.addImage('/assets/img/membrete.png', 'PNG', 0, 0, 216, 35);
    } catch(e){}

    // FECHA Y HORA
    doc.setFontSize(9);
    const ahora = new Date();
    doc.text(
        `Fecha de descarga: ${ahora.toLocaleDateString()} | Hora: ${ahora.toLocaleTimeString()}`,
        14, 42
    );

    doc.autoTable({
        html: '#tablaCardio',
        startY: 48,
        theme: 'grid',
        styles: { fontSize: 8 },
        headStyles: { fillColor: [29, 111, 66] }
    });

    doc.save('reporte_cardiovascular.pdf');
}

function generarExcel() {
    const table = document.getElementById("tablaCardio");
    const wb = XLSX.utils.table_to_book(table, { sheet: "Cardiovascular" });
    XLSX.writeFile(wb, 'reporte_cardiovascular.xlsx');
}
</script>

</body>
</html>
