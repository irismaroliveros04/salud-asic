<main class="full-box main-container">
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-procedures'
        ]); ?>

        <?php include __DIR__ . '/../renal/partials/tabs.php'; ?>

        <div class="container-fluid">
            <div class="table-responsive">
                <table id="lista" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Hemo/Peritoneal F</th>
                            <th>Hemo/Peritoneal M</th>
                            <th>Máquinas Hemo O</th>
                            <th>Máquinas Hemo I</th>
                            <th>Máquinas Peritoneal O</th>
                            <th>Máquinas Peritoneal I</th>
                            <th>Sillones O</th>
                            <th>Sillones I</th>
                            <th>Plantas Osmosis O</th>
                            <th>Plantas Osmosis I</th>
                            <th>Fecha de Registro</th>
                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dialisis as $d): ?>
                        <tr>
                            <td><?= htmlspecialchars($d['hemodialisis_peritoneal_f']) ?></td>
                            <td><?= htmlspecialchars($d['hemodialisis_peritoneal_m']) ?></td>
                            <td><?= htmlspecialchars($d['maquinas_hemodialisis_o']) ?></td>
                            <td><?= htmlspecialchars($d['maquinas_hemodialisis_i']) ?></td>
                            <td><?= htmlspecialchars($d['maquinas_peritoneal_o']) ?></td>
                            <td><?= htmlspecialchars($d['maquinas_peritoneal_i']) ?></td>
                            <td><?= htmlspecialchars($d['sillones_o']) ?></td>
                            <td><?= htmlspecialchars($d['sillones_i']) ?></td>
                            <td><?= htmlspecialchars($d['plantas_osmosis_o']) ?></td>
                            <td><?= htmlspecialchars($d['plantas_osmosis_i']) ?></td>
                            <td><?= htmlspecialchars($d['fecha']) ?></td>
                            <td>
                                <a href="/dialisis/editar/<?= $d['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                                    <i class="far fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Hemo/Peritoneal F</th>
                            <th>Hemo/Peritoneal M</th>
                            <th>Máquinas Hemo O</th>
                            <th>Máquinas Hemo I</th>
                            <th>Máquinas Peritoneal O</th>
                            <th>Máquinas Peritoneal I</th>
                            <th>Sillones O</th>
                            <th>Sillones I</th>
                            <th>Plantas Osmosis O</th>
                            <th>Plantas Osmosis I</th>
                            <th>Fecha de Registro</th>
                            <th>Editar</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Sumar los valores numéricos -->
        <?php
        $contador = [
            'hemodialisis_peritoneal_f' => 0,
            'hemodialisis_peritoneal_m' => 0,
            'maquinas_hemodialisis_o' => 0,
            'maquinas_hemodialisis_i' => 0,
            'maquinas_peritoneal_o' => 0,
            'maquinas_peritoneal_i' => 0,
            'sillones_o' => 0,
            'sillones_i' => 0,
            'plantas_osmosis_o' => 0,
            'plantas_osmosis_i' => 0
        ];

        foreach ($dialisis as $d) {
            foreach ($contador as $key => $val) {
                $contador[$key] += intval($d[$key]);
            }
        }
        ?>

        <div class="container mt-5">
            <h4>Resumen de Diálisis</h4>
            <canvas id="dialisisChart" width="400" height="200"></canvas>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
       <script>
const ctx = document.getElementById('dialisisChart').getContext('2d');
const dialisisChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [
            'Hemo/Peritoneal F',
            'Hemo/Peritoneal M',
            'Máquinas Hemo O',
            'Máquinas Hemo I',
            'Máquinas Peritoneal O',
            'Máquinas Peritoneal I',
            'Sillones O',
            'Sillones I',
            'Plantas Osmosis O',
            'Plantas Osmosis I'
        ],
        datasets: [{
            label: 'Cantidad',
            data: [
                <?= $contador['hemodialisis_peritoneal_f'] ?>,
                <?= $contador['hemodialisis_peritoneal_m'] ?>,
                <?= $contador['maquinas_hemodialisis_o'] ?>,
                <?= $contador['maquinas_hemodialisis_i'] ?>,
                <?= $contador['maquinas_peritoneal_o'] ?>,
                <?= $contador['maquinas_peritoneal_i'] ?>,
                <?= $contador['sillones_o'] ?>,
                <?= $contador['sillones_i'] ?>,
                <?= $contador['plantas_osmosis_o'] ?>,
                <?= $contador['plantas_osmosis_i'] ?>
            ],
            backgroundColor: [
                'rgba(255, 99, 132, 0.6)',
                'rgba(54, 162, 235, 0.6)',
                'rgba(255, 206, 86, 0.6)',
                'rgba(75, 192, 192, 0.6)',
                'rgba(153, 102, 255, 0.6)',
                'rgba(255, 159, 64, 0.6)',
                'rgba(199, 199, 199, 0.6)',
                'rgba(83, 102, 255, 0.6)',
                'rgba(255, 102, 255, 0.6)',
                'rgba(102, 255, 178, 0.6)'
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(199, 199, 199, 1)',
                'rgba(83, 102, 255, 1)',
                'rgba(255, 102, 255, 1)',
                'rgba(102, 255, 178, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                stepSize: 1
            }
        }
    }
});
</script>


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
