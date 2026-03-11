<?php
/* ======================================================
   CONEXIÓN
====================================================== */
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

/* ======================================================
   FILTRO DE FECHAS (RANGO)
====================================================== */
$fecha_inicio = $_GET['fi'] ?? date('Y-m-01');
$fecha_fin    = $_GET['ff'] ?? date('Y-m-d');

// evitar fechas futuras
$hoy = date('Y-m-d');
if ($fecha_fin > $hoy) $fecha_fin = $hoy;
if ($fecha_inicio > $fecha_fin) $fecha_inicio = $fecha_fin;

/* ======================================================
   FUNCIÓN CONSOLIDADO
====================================================== */
function consolidar($pdo, $tabla, $cols, $fi, $ff)
{
    $sumas = [];
    foreach ($cols as $c) {
        $sumas[] = "SUM(CAST($c AS UNSIGNED)) AS $c";
    }

    $sql = "SELECT " . implode(',', $sumas) . "
            FROM $tabla
            WHERE fecha BETWEEN :fi AND :ff";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':fi' => $fi,
        ':ff' => $ff
    ]);

    return $stmt->fetch();
}

/* ======================================================
   COLUMNAS
====================================================== */
$otras_cols = [
    'infarto_miocardio',
    'angina_inestable',
    'angina_estable',
    'angina_prinzmetal',
    'crisis_hipertensiva',
    'insuficiencia_cardiaca_hta',
    'edema_agudo_pulmonar',
    'accidente_cerebro_vascular'
];

$cronicas_cols = [
    'cardiopatia_isquemica_cronica',
    'nefropatia_hipertensiva',
    'arritmias',
    'valvulopatia',
    'miocardiopatia_dilatada'
];

$riesgo_cols = [
    'total_m',
    'total_f',
    'consulta_primera',
    'consulta_sucesivas'
];

$otros_cols = [
    'hta_estadio_1',
    'hta_estadio_2',
    'chagas',
    'hta_diabetes_tipo_1',
    'hta_diabetes_tipo_2',
    'fallecidos',
    'pesquisados'
];

/* ======================================================
   CONSULTAS
====================================================== */
$otras    = consolidar($pdo, 'otras_complicaciones', $otras_cols, $fecha_inicio, $fecha_fin);
$cronicas = consolidar($pdo, 'complicaciones_cronicas', $cronicas_cols, $fecha_inicio, $fecha_fin);
$riesgo   = consolidar($pdo, 'alto_riesgo_hta', $riesgo_cols, $fecha_inicio, $fecha_fin);
$otros    = consolidar($pdo, 'otros_total_cardio', $otros_cols, $fecha_inicio, $fecha_fin);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Consolidado Cardiovascular</title>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<style>
body { font-family: Arial; background:#f4f6f9; padding:20px }
.contenedor { background:#fff; padding:20px; border-radius:15px }
.filtros { display:flex; gap:15px; margin-bottom:20px; align-items:end }
label { font-size:13px; font-weight:bold }
button { padding:8px 15px; border:none; cursor:pointer; color:#fff }
.tabla { width:100%; border-collapse:collapse }
.tabla th { background:#1D6F42; color:#fff; padding:10px }
.tabla td { border:1px solid #ddd; padding:8px; text-align:center }
.modulo { background:#f1f1f1; font-weight:bold; text-align:left }
</style>
</head>

<body>

<div class="contenedor">
       <button type="button" onclick="volver()" style="background:#6c757d">
    Volver
</button>

<h3>Reporte Consolidado Cardiovascular</h3>
<p><strong>Periodo:</strong> <?= $fecha_inicio ?> al <?= $fecha_fin ?></p>

<form method="GET" class="filtros">
 
    <div>
        <label>Desde</label>
        <input type="date" name="fi" value="<?= $fecha_inicio ?>">
    </div>

    <div>
        <label>Hasta</label>
        <input type="date" name="ff" value="<?= $fecha_fin ?>">
    </div>

    <div>
        <button style="background:#1D6F42">Filtrar</button>
        <button type="button" onclick="pdf()" style="background:#dc3545">PDF</button>
        <button type="button" onclick="excel()" style="background:#28a745">Excel</button>
    </div>
</form>

<table class="tabla" id="tabla">
<thead>
<tr>
<th>Módulo</th>
<th>Indicador</th>
<th>Total</th>
</tr>
</thead>
<tbody>

<?php
$secciones = [
    'OTRAS COMPLICACIONES' => $otras,
    'COMPLICACIONES CRÓNICAS' => $cronicas,
    'ALTO RIESGO HTA' => $riesgo,
    'OTROS TOTALES' => $otros
];

foreach ($secciones as $titulo => $datos):

    // verificar si hay al menos un valor > 0
    $mostrar = false;
    foreach ($datos as $v) {
        if ((int)$v > 0) { $mostrar = true; break; }
    }

    if (!$mostrar) continue;
?>
<tr><td colspan="3" style="height:15px"></td></tr>
<tr>
    <td colspan="3" class="modulo"><?= $titulo ?></td>
</tr>

<?php foreach ($datos as $k => $v): ?>
<?php if ((int)$v > 0): ?>
<tr>
<td><?= $titulo ?></td>
<td><?= strtoupper(str_replace('_',' ',$k)) ?></td>
<td><?= $v ?></td>
</tr>
<?php endif; endforeach; endforeach; ?>

</tbody>
</table>
</div>

<script>
function pdf(){
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('l','mm','letter'); // horizontal

    // ===== MEMBRETE =====
    try {
        doc.addImage(
            '/assets/img/membrete.png',
            'PNG',
            0,      // X
            0,      // Y
            279,    // ancho carta horizontal
            35      // alto
        );
    } catch(e){}

    // ===== TÍTULOS =====
    let y = 45;

    doc.setFontSize(14);
    doc.text("REPORTE CONSOLIDADO CARDIOVASCULAR", 14, y);

    y += 8;
    doc.setFontSize(10);
    doc.text("Periodo: <?= $fecha_inicio ?> al <?= $fecha_fin ?>", 14, y);

    y += 8;

    // ===== TABLA =====
    doc.autoTable({
        html: '#tabla',
        startY: y,
        theme: 'grid',
        headStyles: {
            fillColor: [29, 111, 66]
        },
        styles: {
            fontSize: 9,
            cellPadding: 3
        }
    });

    doc.save("Consolidado_Cardiovascular.pdf");
}

function excel() {
    const table = document.getElementById("tabla");
    const wb = XLSX.utils.table_to_book(table, { sheet: "Cardiovascular" });
    XLSX.writeFile(wb, 'reporte_cardiovascular.xlsx');
}

</script>

<script>
function volver(){
    window.location.href = "/cardiovascular";
}
</script>



</body>
</html>
