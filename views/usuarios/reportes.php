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
$rol          = $_GET['rol'] ?? '';
$estado       = $_GET['estado'] ?? '';
$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin    = $_GET['fecha_fin'] ?? '';

$sql = "SELECT nombre, apellido, cedula, telefono, correo, rol, estado, creado_en
        FROM usuarios
        WHERE 1=1";

$params = [];

/* 👉 FILTRO POR ROL */
if ($rol) {
    $sql .= " AND rol = :rol";
    $params[':rol'] = $rol;
}

/* 👉 FILTRO POR ESTADO */
if ($estado !== '') {
    $sql .= " AND estado = :estado";
    $params[':estado'] = $estado;
}

/* 👉 FILTRO POR FECHA DE REGISTRO */
if ($fecha_inicio && $fecha_fin) {
    $sql .= " AND DATE(creado_en) BETWEEN :fi AND :ff";
    $params[':fi'] = $fecha_inicio;
    $params[':ff'] = $fecha_fin;
}

$sql .= " ORDER BY creado_en DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Usuarios</title>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
<div class="contenido-principal">

    <a href="/usuarios" class="reporte-btn reporte-btn--pdf" style="text-decoration:none;">
        <i class="fas fa-arrow-left"></i> Volver
    </a>

    <div class="reporte-pacientes">
        <h3 class="reporte-pacientes__titulo">Reporte de Usuarios</h3>

        <form method="GET" class="reporte-pacientes__filtros">

            <div class="reporte-campo">
                <label for="rol">Rol</label>
                <select name="rol" id="rol">
                    <option value="">Todos</option>
<option value="Coordinador(a)" <?= $rol=='Coordinador(a)'?'selected':'' ?>>Coordinador</option>
<option value="Jefe(a) de Programas" <?= $rol=='Jefe(a) de Programas'?'selected':'' ?>>Jefe de Programas</option>
<option value="Doctor(a) en Jefe" <?= $rol=='Doctor(a) en Jefe'?'selected':'' ?>>Doctor Jefe</option>

                </select>
            </div>

            <div class="reporte-campo">
                <label for="estado">Estado</label>
                <select name="estado" id="estado">
                    <option value="">Todos</option>
                    <option value="activo" <?= $estado=='activo'?'selected':'' ?>>Activo</option>
                    <option value="inactivo" <?= $estado=='inactivo'?'selected':'' ?>>Inactivo</option>
                </select>
            </div>

            <div class="reporte-campo">
                <label for="fecha_inicio">Desde</label>
                <input type="date" name="fecha_inicio" id="fecha_inicio" value="<?= htmlspecialchars($fecha_inicio) ?>">
            </div>

            <div class="reporte-campo">
                <label for="fecha_fin">Hasta</label>
                <input type="date" name="fecha_fin" id="fecha_fin" value="<?= htmlspecialchars($fecha_fin) ?>">
            </div>

            <div class="reporte-acciones">
                <button class="reporte-btn reporte-btn--filtrar" type="submit">
                    <i class="fas fa-filter"></i> Generar
                </button>
                <button type="button" onclick="window.location='reportes.php'" class="reporte-btn reporte-btn--limpiar">
                    <i class="fas fa-eraser"></i> Limpiar
                </button>
                <button type="button" onclick="generarPDF()" class="reporte-btn reporte-btn--pdf">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
                <button type="button" onclick="generarExcel()" class="reporte-btn" style="background-color:#1D6F42;color:white;border:none;">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
            </div>
        </form>

        <table class="reporte-tabla" id="tablaUsuarios">
            <thead>
                <tr>
                    <th>Cédula</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Fecha Registro</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['cedula']) ?></td>
                    <td><?= htmlspecialchars($u['nombre']) ?></td>
                    <td><?= htmlspecialchars($u['apellido']) ?></td>
                    <td><?= htmlspecialchars($u['correo']) ?></td>
                    <td><?= $u['rol'] ?></td>
                    <td><?= $u['estado'] == 'activo' ? 'Activo' : 'Inactivo' ?></td>
                    <td><?= htmlspecialchars($u['creado_en']) ?></td>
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
    const pageWidth = doc.internal.pageSize.getWidth();
    const membreteHeight = 35; // altura fija como antes
    const membreteY = 0; // mismo top que antes

    const img = new Image();
    img.src = membreteUrl;

    img.onload = function() {
        // Calculamos el ancho proporcional para mantener la imagen centrada
        const imgWidth = pageWidth; // ocupa todo el ancho de la página como antes
        doc.addImage(img, 'PNG', 0, membreteY, imgWidth, membreteHeight);

        // 2. FECHA Y HORA DE DESCARGA (igual que tu script original)
        doc.setFontSize(9);
        doc.setFont("helvetica", "normal");
        const ahora = new Date();
        const fecha = ahora.toLocaleDateString();
        const hora = ahora.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        doc.text('Fecha de descarga: ' + fecha + '  |  Hora: ' + hora, 14, 42); 

        // 3. TABLA DE DATOS
        doc.autoTable({
            html: '#tablaUsuarios', // ajustamos a tabla de usuarios
            startY: 48, 
            theme: 'grid',
            styles: { fontSize: 8 },
            headStyles: { fillColor: [29, 111, 66] }
        });

        doc.save('reporte_usuarios.pdf');
    };

    img.onerror = function() {
        console.error("No se pudo cargar la imagen del membrete oficial.");
        // Si falla, seguimos igual sin la imagen
        doc.setFontSize(9);
        doc.setFont("helvetica", "normal");
        const ahora = new Date();
        const fecha = ahora.toLocaleDateString();
        const hora = ahora.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        doc.text('Fecha de descarga: ' + fecha + '  |  Hora: ' + hora, 14, 42); 

        doc.autoTable({
            html: '#tablaUsuarios',
            startY: 48, 
            theme: 'grid',
            styles: { fontSize: 8 },
            headStyles: { fillColor: [29, 111, 66] }
        });

        doc.save('reporte_usuarios.pdf');
    };
}

function generarExcel() {
    const table = document.getElementById("tablaUsuarios");
    const wb = XLSX.utils.table_to_book(table, { sheet: "Usuarios" });
    XLSX.writeFile(wb, 'reporte_usuarios.xlsx');
}
</script>


</body>
</html>
