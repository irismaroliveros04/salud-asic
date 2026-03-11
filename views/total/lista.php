<main class="full-box main-container">
    <!-- Page content -->
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-heart-pulse'
        ]); ?>
        <?php include __DIR__ . '/../cardiovascular/partials/tabs.php'; ?>

        <!-- Main content -->
        <div class="container-fluid">
            <div class="table-responsive">
                <table id="lista" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>HTA Estadio 1</th>
                            <th>HTA Estadio 2</th>
                            <th>Chagas</th>
                            <th>HTA + Diabetes Tipo 1</th>
                            <th>HTA + Diabetes Tipo 2</th>
                            <th>Fallecidos</th>
                            <th>Pesquisados</th>
                            <th>Fecha de Registro</th>

                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($totales as $total): ?>
                        <tr>
                            <td><?= htmlspecialchars($total['hta_estadio_1']) ?></td>
                            <td><?= htmlspecialchars($total['hta_estadio_2']) ?></td>
                            <td><?= htmlspecialchars($total['chagas']) ?></td>
                            <td><?= htmlspecialchars($total['hta_diabetes_tipo_1']) ?></td>
                            <td><?= htmlspecialchars($total['hta_diabetes_tipo_2']) ?></td>
                            <td><?= htmlspecialchars($total['fallecidos']) ?></td>
                            <td><?= htmlspecialchars($total['pesquisados']) ?></td>
                            <td><?= htmlspecialchars($total['fecha']) ?></td>

                            <td>
                                <a href="/total/editar/<?= $total['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                                    <i class="far fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>HTA Estadio 1</th>
                            <th>HTA Estadio 2</th>
                            <th>Chagas</th>
                            <th>HTA + Diabetes Tipo 1</th>
                            <th>HTA + Diabetes Tipo 2</th>
                            <th>Fallecidos</th>
                            <th>Pesquisados</th>
                            <th>Fecha de Registro</th>
                            <th>Editar</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <?php
        // Sumar los valores de cada campo
        $contador = [
            'hta_estadio_1' => 0,
            'hta_estadio_2' => 0,
            'chagas' => 0,
            'hta_diabetes_tipo_1' => 0,
            'hta_diabetes_tipo_2' => 0,
            'fallecidos' => 0,
            'pesquisados' => 0
        ];

        foreach ($totales as $t) {
            $contador['hta_estadio_1'] += intval($t['hta_estadio_1']);
            $contador['hta_estadio_2'] += intval($t['hta_estadio_2']);
            $contador['chagas'] += intval($t['chagas']);
            $contador['hta_diabetes_tipo_1'] += intval($t['hta_diabetes_tipo_1']);
            $contador['hta_diabetes_tipo_2'] += intval($t['hta_diabetes_tipo_2']);
            $contador['fallecidos'] += intval($t['fallecidos']);
            $contador['pesquisados'] += intval($t['pesquisados']);
        }
        ?>

        <div class="container mt-5">
            <h4>Resumen de Totales Cardiovasculares</h4>
            <canvas id="totalChart" width="400" height="200"></canvas>
        </div>

        <!-- Chart.js CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        const ctx = document.getElementById('totalChart').getContext('2d');

        const totalChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    'HTA Estadio 1',
                    'HTA Estadio 2',
                    'Chagas',
                    'HTA + Diabetes Tipo 1',
                    'HTA + Diabetes Tipo 2',
                    'Fallecidos',
                    'Pesquisados'
                ],
                datasets: [{
                    label: 'Cantidad',
                    data: [
                        <?= $contador['hta_estadio_1'] ?>,
                        <?= $contador['hta_estadio_2'] ?>,
                        <?= $contador['chagas'] ?>,
                        <?= $contador['hta_diabetes_tipo_1'] ?>,
                        <?= $contador['hta_diabetes_tipo_2'] ?>,
                        <?= $contador['fallecidos'] ?>,
                        <?= $contador['pesquisados'] ?>
                    ],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)',
                        'rgba(255, 159, 64, 0.6)',
                        'rgba(46, 204, 113, 0.6)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)',
                        'rgba(46, 204, 113, 1)'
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
                })
            })(jQuery);
        </script>
    </section>
</main>
