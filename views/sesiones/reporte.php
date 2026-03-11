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
   FILTROS (ESTADO AGREGADO)
======================= */
$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin    = $_GET['fecha_fin'] ?? '';
$programa     = $_GET['programa'] ?? '';
$estado       = $_GET['estado'] ?? ''; // <-- NUEVO

$sql = "SELECT fecha_actividad, programa_salud, tema, descripcion_actividad, estado,
               lugar, num_participante, responsables, individual_colectivamente
        FROM sesiones_educativas
        WHERE 1=1";

$params = [];

if ($fecha_inicio && $fecha_fin) {
    $sql .= " AND fecha_actividad BETWEEN :fi AND :ff";
    $params[':fi'] = $fecha_inicio;
    $params[':ff'] = $fecha_fin;
}

if ($programa !== '') {
    $sql .= " AND programa_salud = :programa";
    $params[':programa'] = $programa;
}

/* 👉 FILTRO POR ESTADO */
if ($estado !== '') {
    $sql .= " AND estado = :estado";
    $params[':estado'] = $estado;
}

$sql .= " ORDER BY fecha_actividad DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$sesiones = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Sesiones Educativas</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="contenido-principal">

    <a href="/sesiones" class="reporte-btn reporte-btn--pdf" style="text-decoration:none;">
        <i class="fas fa-arrow-left"></i> Volver
    </a>

    <div class="reporte-pacientes">

        <h3 class="reporte-pacientes__titulo">
            Reporte de Sesiones Educativas 
        </h3>

        <form method="GET" class="reporte-pacientes__filtros">

            <div class="reporte-campo">
                <label for="fecha_inicio">Desde</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio"
                       value="<?= htmlspecialchars($fecha_inicio) ?>">
            </div>

            <div class="reporte-campo">
                <label for="fecha_fin">Hasta</label>
                <input type="date" id="fecha_fin" name="fecha_fin"
                       value="<?= htmlspecialchars($fecha_fin) ?>">
            </div>

            <div class="reporte-campo">
                <label for="programa">Programa de Salud</label>
                <select name="programa" id="programa">
                    <option value="">Todos</option>
                    <option value="Cardiovascular" <?= $programa=='Cardiovascular'?'selected':'' ?>>Cardiovascular</option>
                    <option value="Renal" <?= $programa=='Renal'?'selected':'' ?>>Renal</option>
                    <option value="Salud Respiratoria" <?= $programa=='Salud Respiratoria'?'selected':'' ?>>Salud Respiratoria</option>
                </select>
            </div>

            <div class="reporte-campo">
                <label for="estado">Estado</label>
                <select name="estado" id="estado">
                    <option value="">Todos</option>
                    <option value="programada" <?= $estado=='programada'?'selected':'' ?>>Programada</option>
                    <option value="cancelada" <?= $estado=='cancelada'?'selected':'' ?>>Cancelada</option>
                </select>
            </div>

            <div class="reporte-acciones">
                <button class="reporte-btn reporte-btn--filtrar" type="submit">
                    <i class="fas fa-filter"></i> Generar
                </button>

                <button type="button"
                        onclick="window.location='/sesiones/reporte'"
                        class="reporte-btn reporte-btn--limpiar">
                    <i class="fas fa-eraser"></i> Limpiar
                </button>

                <button type="button"
                        onclick="generarPDF()"
                        class="reporte-btn reporte-btn--pdf">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>

                <button type="button"
                        onclick="generarExcel()"
                        class="reporte-btn"
                        style="background-color:#1D6F42;color:white;border:none;">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
            </div>

        </form>

        <table class="reporte-tabla" id="tablaSesiones">
            <thead>
                <tr>
                    <th>Fecha Actividad</th>
                    <th>Programa de Salud</th>
                    <th>Tema</th>
                    <th>Descripción</th>
                    <th>Responsable</th>
                    <th>Lugar</th>
                    <th>Participantes</th>
                    <th>Modalidad</th>
                    <th>Estado</th> </tr>
            </thead>
            <tbody>
                <?php foreach ($sesiones as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['fecha_actividad']) ?></td>
                    <td><?= htmlspecialchars($s['programa_salud']) ?></td>
                    <td><?= htmlspecialchars($s['tema']) ?></td>
                    <td><?= htmlspecialchars($s['descripcion_actividad']) ?></td>
                    <td><?= htmlspecialchars($s['responsables']) ?></td>
                    <td><?= htmlspecialchars($s['lugar']) ?></td>
                    <td><?= htmlspecialchars($s['num_participante']) ?></td>
                    <td><?= htmlspecialchars($s['individual_colectivamente']) ?></td>
                    <td><?= htmlspecialchars($s['estado']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<script>
// (Tus funciones de JS se mantienen idénticas)
function generarPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p', 'mm', 'letter');
    const img = new Image();
    img.src = '/assets/img/membrete.png';
    img.onload = function () {
        doc.addImage(img, 'PNG', 0, 0, 216, 35);
        const ahora = new Date();
        const fecha = ahora.toLocaleDateString();
        const hora = ahora.toLocaleTimeString();
        doc.setFontSize(9);
        doc.text('Fecha de descarga: ' + fecha + ' | Hora: ' + hora, 14, 42);
        doc.autoTable({
            html: '#tablaSesiones',
            startY: 48,
            theme: 'grid',
            styles: { fontSize: 7 },
            headStyles: { fillColor: [29, 111, 66] }
        });
        doc.save('reporte_sesiones_educativas.pdf');
    };
}

function generarExcel() {
    const table = document.getElementById("tablaSesiones");
    const wb = XLSX.utils.table_to_book(table, { sheet: "Sesiones Educativas" });
    XLSX.writeFile(wb, 'reporte_sesiones_educativas.xlsx');
}
</script>

</body>
</html>