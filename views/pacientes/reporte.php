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
$sexo         = $_GET['sexo'] ?? '';

$sql = "SELECT cedula, nombre, apellido, sexo, fecha_nacimiento, peso, talla
        FROM censo_paciente
        WHERE 1=1";

$params = [];

/* 👉 FILTRO POR FECHA DE CREACIÓN */
if ($fecha_inicio && $fecha_fin) {
    $sql .= " AND DATE(creado_en) BETWEEN :fi AND :ff";
    $params[':fi'] = $fecha_inicio;
    $params[':ff'] = $fecha_fin;
}

/* 👉 FILTRO POR SEXO */
if ($sexo) {
    $sql .= " AND sexo = :sexo";
    $params[':sexo'] = $sexo;
}

$sql .= " ORDER BY creado_en DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pacientes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Pacientes</title>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

<div class="contenido-principal">

    <a href="/pacientes" class="reporte-btn reporte-btn--pdf" style="text-decoration:none;">
        <i class="fas fa-arrow-left"></i> Volver
    </a>

    <div class="reporte-pacientes">

        <h3 class="reporte-pacientes__titulo">Reporte de Pacientes</h3>

        <form method="GET" class="reporte-pacientes__filtros">

            <div class="reporte-campo">
                <label for="fecha_inicio">Desde</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" value="<?= htmlspecialchars($fecha_inicio) ?>">
            </div>

            <div class="reporte-campo">
                <label for="fecha_fin">Hasta</label>
                <input type="date" id="fecha_fin" name="fecha_fin" value="<?= htmlspecialchars($fecha_fin) ?>">
            </div>

            <div class="reporte-acciones">
                <button class="reporte-btn reporte-btn--filtrar" type="submit">
                    <i class="fas fa-filter"></i> Generar
                </button>

                <button type="button"
                        onclick="window.location='reportes.php'"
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
                        class="reporte-btn" style="background-color: #1D6F42; color: white; border:none; padding: 10px 15px; border-radius: 5px; cursor: pointer;">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
            </div>
        </form>

        <table class="reporte-tabla" id="tablaPacientes">
            <thead>
                <tr>
                    <th>Cédula</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Edad</th> <th>Sexo</th>
                    <th>Fecha Nac.</th>
                    <th>Peso</th>
                    <th>Talla</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pacientes as $p): ?>
                <?php 
                    // Cálculo de edad automático usando la fecha de nacimiento de la BD
                    $fechaNac = new DateTime($p['fecha_nacimiento']);
                    $hoy = new DateTime();
                    $edad = $hoy->diff($fechaNac)->y;
                ?>
                <tr>
                    <td><?= htmlspecialchars($p['cedula']) ?></td>
                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                    <td><?= htmlspecialchars($p['apellido']) ?></td>
                    <td><?= $edad ?></td> <td><?= htmlspecialchars($p['sexo']) ?></td>
                    <td><?= htmlspecialchars($p['fecha_nacimiento']) ?></td>
                    <td><?= htmlspecialchars($p['peso']) ?></td>
                    <td><?= htmlspecialchars($p['talla']) ?></td>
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

    // 1. MEMBRETE OFICIAL
    const membreteUrl = '/assets/img/membrete.png'; 
    try {
        doc.addImage(membreteUrl, 'PNG', 0, 0, 216, 35);
    } catch (e) {
        console.error("No se pudo cargar la imagen del membrete oficial.");
    }

    // 2. FECHA Y HORA DE DESCARGA
    doc.setFontSize(9);
    doc.setFont("helvetica", "normal");
    
    const ahora = new Date();
    const fecha = ahora.toLocaleDateString();
    const hora = ahora.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    
    doc.text('Fecha de descarga: ' + fecha + '  |  Hora: ' + hora, 14, 42); 

    // 3. TABLA DE DATOS
    doc.autoTable({
        html: '#tablaPacientes',
        startY: 48, 
        theme: 'grid',
        styles: { fontSize: 8 },
        headStyles: { fillColor: [29, 111, 66] }
    });

    doc.save('reporte_pacientes.pdf');
}

function generarExcel() {
    
    const table = document.getElementById("tablaPacientes");
    const wb = XLSX.utils.table_to_book(table, { sheet: "Pacientes" });
    XLSX.writeFile(wb, 'reporte_pacientes.xlsx');
}
</script>

</body>
</html>