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

$sql = "SELECT *
        FROM entrega_medicamento
        WHERE 1=1";

$params = [];

if ($fecha_inicio && $fecha_fin) {
    $sql .= " AND fecha BETWEEN :fi AND :ff";
    $params[':fi'] = $fecha_inicio;
    $params[':ff'] = $fecha_fin;
}

$sql .= " ORDER BY fecha DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$entregas = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Entrega de Medicamentos</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

    <div class="contenido-principal">

        <a href="/medicamentos" class="reporte-btn reporte-btn--pdf" style="text-decoration:none;">
            <i class="fas fa-arrow-left"></i> Volver
        </a>

        <div class="reporte-pacientes">

            <h3 class="reporte-pacientes__titulo">Reporte de Entrega de Medicamentos</h3>

            <form method="GET" class="reporte-pacientes__filtros">

                <div class="reporte-campo">
                    <label for="fecha_inicio">Desde</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($fecha_inicio) ?>">
                </div>

                <div class="reporte-campo">
                    <label for="fecha_fin">Hasta</label>
                    <input type="date" id="fecha_fin" name="fecha_fin" max="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($fecha_fin) ?>">
                </div>

                <div class="reporte-acciones">
                    <button class="reporte-btn reporte-btn--filtrar" type="submit">
                        <i class="fas fa-filter"></i> Generar
                    </button>

                    <button type="button"
                        onclick="window.location='reporte.php'"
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

            <table class="reporte-tabla" id="tablaEntregas">
                <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Paciente</th>
                        <th>Edad</th>
                        <th>Sexo</th>
                        <th>Dirección</th>
                        <th>Hipertensión</th>
                        <th>Medicamento</th>
                        <th>Fecha de Entrega</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entregas as $i => $e): ?>
                        <tr>
                            <td><?= htmlspecialchars($e['cedula']) ?></td>
                            <td><?= htmlspecialchars($e['nombre'] . ' ' . $e['apellido']) ?></td>
                            <td><?= htmlspecialchars($e['edad']) ?></td>
                            <td><?= htmlspecialchars($e['sexo']) ?></td>
                            <td><?= htmlspecialchars($e['direccion']) ?></td>
                            <td><?= htmlspecialchars($e['hipertension_arterial'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($e['medicamento']) ?></td>
                            <td><?= htmlspecialchars(date('d/m/Y', strtotime($e['fecha']))) ?></td>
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

            // 1. MEMBRETE
            const membreteUrl = '/assets/img/membrete.png';
            try {
                doc.addImage(membreteUrl, 'PNG', 0, 0, 216, 35);
            } catch (e) {}

            // 2. FECHA Y HORA
            doc.setFontSize(9);
            const ahora = new Date();
            doc.text(`Fecha de descarga: ${ahora.toLocaleDateString()}  |  Hora: ${ahora.toLocaleTimeString()}`, 14, 42);

            // 3. TABLA
            doc.autoTable({
                html: '#tablaEntregas',
                startY: 48,
                theme: 'grid',
                styles: {
                    fontSize: 8
                },
                headStyles: {
                    fillColor: [29, 111, 66]
                }
            });

            doc.save('entrega_medicamento.pdf');
        }

        function generarExcel() {
            const table = document.getElementById("tablaEntregas");
            const wb = XLSX.utils.table_to_book(table, {
                sheet: "Entregas"
            });
            XLSX.writeFile(wb, 'entrega_medicamento.xlsx');
        }
    </script>



</body>

</html>