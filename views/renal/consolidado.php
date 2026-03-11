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
$dialisis_cols = [
    'hemodialisis_peritoneal_f',
    'hemodialisis_peritoneal_m',
    'maquinas_hemodialisis_o',
    'maquinas_hemodialisis_i',
    'maquinas_peritoneal_o',
    'maquinas_peritoneal_i',
    'sillones_o',
    'sillones_i',
    'plantas_osmosis_o',
    'plantas_osmosis_i'
];

$censo_cols = [
    'consultas_primera_m',
    'consultas_primera_f',
    'consultas_sucesivas_m',
    'consultas_sucesivas_f'
];

$causas_cols = [
    'calculos_renales',
    'anomalias_congenitas',
    'trastornos_autoinmunitarios',
    'lesion',
    'infeccion',
    'glomerulonefritis',
    'nefropatia_obstructiva',
    'nefroangioesclerosis',
    'poliquistosis_renal',
    'nefropatia_diabetica',
    'reacciones_adversas',
    'trastornos_cardiovasculares',
    'hiperplasia_prostatica',
    'ca_prostata',
    'ca_utero',
    'diabetes',
    'toxicos',
    'otros'
];

/* ======================================================
   CONSULTAS
====================================================== */
$dialisis = consolidar($pdo, 'peritoneal_hemodialisis', $dialisis_cols, $fecha_inicio, $fecha_fin);
$censo    = consolidar($pdo, 'num_pacientes_censo', $censo_cols, $fecha_inicio, $fecha_fin);
$causas   = consolidar($pdo, 'causa', $causas_cols, $fecha_inicio, $fecha_fin);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Consolidado Renal</title>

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
<button type="button" onclick="volver()" style="background:#6c757d">Volver</button>

<h3>Reporte Consolidado Renal</h3>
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
    'DIÁLISIS PERITONEAL' => $dialisis,
    'NÚMERO DE PACIENTES (CENSO)' => $censo,
    'CAUSAS' => $causas
];

foreach ($secciones as $titulo => $datos):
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

    try {
        doc.addImage('/assets/img/membrete.png','PNG',0,0,279,35);
    } catch(e){}

    let y = 45;
    doc.setFontSize(14);
    doc.text("REPORTE CONSOLIDADO RENAL", 14, y);
    y += 8;
    doc.setFontSize(10);
    doc.text("Periodo: <?= $fecha_inicio ?> al <?= $fecha_fin ?>", 14, y);
    y += 8;

    doc.autoTable({
        html: '#tabla',
        startY: y,
        theme: 'grid',
        headStyles: { fillColor: [29, 111, 66] },
        styles: { fontSize: 9, cellPadding: 3 }
    });

    doc.save("Consolidado_Renal.pdf");
}

function excel() {
    const table = document.getElementById("tabla");
    const wb = XLSX.utils.table_to_book(table, { sheet: "Renal" });
    XLSX.writeFile(wb, 'reporte_renal.xlsx');
}

function volver(){
    window.location.href = "/renal";
}
</script>

</body>
</html>
