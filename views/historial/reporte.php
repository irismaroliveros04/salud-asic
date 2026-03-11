<?php
$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin    = $_GET['fecha_fin'] ?? '';
?>

<div class="contenido-principal">

    <a href="/usuarios" class="reporte-btn reporte-btn--pdf" style="text-decoration:none;">
        <i class="fas fa-arrow-left"></i> Volver
    </a>

    <div class="reporte-pacientes">

        <h3 class="reporte-pacientes__titulo">Reporte de Historial de Usuarios</h3>

        <form method="GET" class="reporte-pacientes__filtros">

            <div class="reporte-campo">
                <label>Desde</label>
                <input type="date" name="fecha_inicio" value="<?= htmlspecialchars($fecha_inicio) ?>">
            </div>

            <div class="reporte-campo">
                <label>Hasta</label>
                <input type="date" name="fecha_fin" value="<?= htmlspecialchars($fecha_fin) ?>">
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
                        style="background-color:#1D6F42;color:white;">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
            </div>
        </form>

        <table class="reporte-tabla" id="tablaHistorial">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Usuario</th>
                    <th>Acción</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historial as $i => $h): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($h['nombre'].' '.$h['apellido']) ?></td>
                    <td><?= htmlspecialchars($h['accion']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($h['fecha'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<style>
    html, body {
    height: 100%;
    margin: 0;
    overflow: hidden; /* ⛔ body NO scrollea */
}

/* Contenedor principal */
.layout-app {
    display: flex;
    height: 100vh;
    width: 100%;
}

/* Sidebar */
.nav-lateral,
.sidebar {
    width: 260px;
    height: 100vh;
    flex-shrink: 0;
}

/* Contenido */
.layout-content {
    flex: 1;
    height: 100vh;
    overflow-y: auto; /* ✅ SOLO aquí hay scroll */
    background: #f8f9fa;
    padding: 20px;
}

</style>

<script>
function generarPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF('p','mm','letter');

    // 🖼️ MEMBRETE / LOGO
    const membreteUrl = '/assets/img/membrete.png';
    try {
        doc.addImage(membreteUrl, 'PNG', 0, 0, 216, 35);
    } catch (e) {
        console.error('No se pudo cargar el membrete');
    }

    // 📅 FECHA Y HORA DE DESCARGA
    doc.setFontSize(9);
    const ahora = new Date();
    const fecha = ahora.toLocaleDateString();
    const hora  = ahora.toLocaleTimeString();

    doc.text(`Fecha de descarga: ${fecha}  |  Hora: ${hora}`, 14, 42);

    // 📊 TABLA
    doc.autoTable({
        html: '#tablaHistorial',
        startY: 48,
        theme: 'grid',
        styles: { fontSize: 8 },
        headStyles: { fillColor: [29, 111, 66] }
    });

    doc.save('historial_usuarios.pdf');
}

function generarExcel() {
    const table = document.getElementById("tablaHistorial");
    const wb = XLSX.utils.table_to_book(table, { sheet: "Historial" });
    XLSX.writeFile(wb, 'historial_usuarios.xlsx');
}
</script>



