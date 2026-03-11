<main class="full-box main-container">
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-notes-medical'
        ]); ?>

        <?php include __DIR__ . '/../renal/partials/tabs.php'; ?>

        <div class="container-fluid">
            <div class="table-responsive">
                <table id="lista" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Cálculos Renales</th>
                            <th>Anomalías Congénitas</th>
                            <th>Trastornos Autoinmunitarios</th>
                            <th>Lesión</th>
                            <th>Infección</th>
                            <th>Glomerulonefritis</th>
                            <th>Nefropatía Obstructiva</th>
                            <th>Nefroangioesclerosis</th>
                            <th>Poliquistosis Renal</th>
                            <th>Nefropatía Diabética</th>
                            <th>Reacciones Adversas</th>
                            <th>Trastornos Cardiovasculares</th>
                            <th>Hiperplasia Prostática</th>
                            <th>CA Próstata</th>
                            <th>CA Útero</th>
                            <th>Diabetes</th>
                            <th>Tóxicos</th>
                            <th>Otros</th>
                            <th>Fecha</th>
                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($causas as $c): ?>
                        <tr>
                            <td><?= htmlspecialchars($c['calculos_renales']) ?></td>
                            <td><?= htmlspecialchars($c['anomalias_congenitas']) ?></td>
                            <td><?= htmlspecialchars($c['trastornos_autoinmunitarios']) ?></td>
                            <td><?= htmlspecialchars($c['lesion']) ?></td>
                            <td><?= htmlspecialchars($c['infeccion']) ?></td>
                            <td><?= htmlspecialchars($c['glomerulonefritis']) ?></td>
                            <td><?= htmlspecialchars($c['nefropatia_obstructiva']) ?></td>
                            <td><?= htmlspecialchars($c['nefroangioesclerosis']) ?></td>
                            <td><?= htmlspecialchars($c['poliquistosis_renal']) ?></td>
                            <td><?= htmlspecialchars($c['nefropatia_diabetica']) ?></td>
                            <td><?= htmlspecialchars($c['reacciones_adversas']) ?></td>
                            <td><?= htmlspecialchars($c['trastornos_cardiovasculares']) ?></td>
                            <td><?= htmlspecialchars($c['hiperplasia_prostatica']) ?></td>
                            <td><?= htmlspecialchars($c['ca_prostata']) ?></td>
                            <td><?= htmlspecialchars($c['ca_utero']) ?></td>
                            <td><?= htmlspecialchars($c['diabetes']) ?></td>
                            <td><?= htmlspecialchars($c['toxicos']) ?></td>
                            <td><?= htmlspecialchars($c['otros']) ?></td>
                            <td><?= htmlspecialchars($c['fecha']) ?></td>
                            <td>
                                <a href="/causas/editar/<?= $c['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                                    <i class="far fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Cálculos Renales</th>
                            <th>Anomalías Congénitas</th>
                            <th>Trastornos Autoinmunitarios</th>
                            <th>Lesión</th>
                            <th>Infección</th>
                            <th>Glomerulonefritis</th>
                            <th>Nefropatía Obstructiva</th>
                            <th>Nefroangioesclerosis</th>
                            <th>Poliquistosis Renal</th>
                            <th>Nefropatía Diabética</th>
                            <th>Reacciones Adversas</th>
                            <th>Trastornos Cardiovasculares</th>
                            <th>Hiperplasia Prostática</th>
                            <th>CA Próstata</th>
                            <th>CA Útero</th>
                            <th>Diabetes</th>
                            <th>Tóxicos</th>
                            <th>Otros</th>
                            <th>Fecha</th>
                            <th>Editar</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Sumar valores para gráficas -->
        <?php
        $contador = [];
        foreach ($causas as $c) {
            foreach ($c as $key => $val) {
                if ($key === 'id' || $key === 'id_consolidados_renal' || $key === 'fecha') continue;
                if (!isset($contador[$key])) $contador[$key] = 0;
                $contador[$key] += intval($val);
            }
        }
        ?>

        <div class="container mt-5">
            <h4>Resumen de Causas</h4>
            <canvas id="causasChart" width="400" height="200"></canvas>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
       <script>
const ctx = document.getElementById('causasChart').getContext('2d');

// Creamos un array de colores, puedes agregar más si hay más causas
const colores = [
    'rgba(255, 99, 132, 0.6)',
    'rgba(54, 162, 235, 0.6)',
    'rgba(255, 206, 86, 0.6)',
    'rgba(75, 192, 192, 0.6)',
    'rgba(153, 102, 255, 0.6)',
    'rgba(255, 159, 64, 0.6)',
    'rgba(199, 199, 199, 0.6)',
    'rgba(83, 102, 255, 0.6)',
    'rgba(255, 102, 255, 0.6)',
    'rgba(102, 255, 102, 0.6)',
    'rgba(255, 153, 51, 0.6)',
    'rgba(102, 204, 255, 0.6)',
    'rgba(255, 102, 102, 0.6)',
    'rgba(102, 255, 204, 0.6)',
    'rgba(204, 102, 255, 0.6)',
    'rgba(255, 255, 102, 0.6)',
    'rgba(102, 102, 255, 0.6)',
    'rgba(255, 102, 204, 0.6)',
    'rgba(102, 255, 102, 0.6)',
    'rgba(255, 153, 153, 0.6)'
];

// Igual para los bordes, pero con opacidad completa
const coloresBorde = colores.map(c => c.replace('0.6', '1'));

const causasChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [
            <?php foreach ($contador as $key => $val) { echo "'$key',"; } ?>
        ],
        datasets: [{
            label: 'Cantidad',
            data: [
                <?php foreach ($contador as $val) { echo "$val,"; } ?>
            ],
            backgroundColor: colores,
            borderColor: coloresBorde,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true, stepSize: 1 }
        }
    }
});
</script>


        <!-- DataTables -->
        <script>
        (function($) {
            new DataTable("#lista", {
                language: datatables_espanol,
                order: [[0, "desc"]],
            });
        })(jQuery);
        </script>

    </section>
</main>
