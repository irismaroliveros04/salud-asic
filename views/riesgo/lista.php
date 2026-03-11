<main class="full-box main-container">
    <!-- Page content -->
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-heart-broken'
        ]); ?>
        <?php include __DIR__ . '/../cardiovascular/partials/tabs.php'; ?>

        <!-- Main content -->
        <div class="container-fluid">
            <div class="table-responsive">
                <table id="lista" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Total Masculino</th>
                            <th>Total Femenino</th>
                            <th>Consulta Primera</th>
                            <th>Consulta Sucesivas</th>
                            <th>Fecha de Registro</th>

                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riesgos as $riesgo): ?>
                        <tr>
                            <td><?= htmlspecialchars($riesgo['total_m']) ?></td>
                            <td><?= htmlspecialchars($riesgo['total_f']) ?></td>
                            <td><?= htmlspecialchars($riesgo['consulta_primera']) ?></td>
                            <td><?= htmlspecialchars($riesgo['consulta_sucesivas']) ?></td>
                            <td><?= htmlspecialchars($riesgo['fecha']) ?></td>


                            <td>
                                <a href="/riesgo/editar/<?= $riesgo['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                                    <i class="far fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total Masculino</th>
                            <th>Total Femenino</th>
                            <th>Consulta Primera</th>
                            <th>Consulta Sucesivas</th>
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
            'total_m' => 0,
            'total_f' => 0,
            'consulta_primera' => 0,
            'consulta_sucesivas' => 0
        ];

        foreach ($riesgos as $r) {
            $contador['total_m'] += intval($r['total_m']);
            $contador['total_f'] += intval($r['total_f']);
            $contador['consulta_primera'] += intval($r['consulta_primera']);
            $contador['consulta_sucesivas'] += intval($r['consulta_sucesivas']);
        }
        ?>

        <div class="container mt-5">
            <h4>Resumen de Riesgos</h4>
            <canvas id="riesgoChart" width="400" height="200"></canvas>
        </div>

        <!-- Chart.js CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        const ctx = document.getElementById('riesgoChart').getContext('2d');

        const riesgoChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    'Total Masculino',
                    'Total Femenino',
                    'Consulta Primera',
                    'Consulta Sucesivas'
                ],
                datasets: [{
                    label: 'Cantidad',
                    data: [
                        <?= $contador['total_m'] ?>,
                        <?= $contador['total_f'] ?>,
                        <?= $contador['consulta_primera'] ?>,
                        <?= $contador['consulta_sucesivas'] ?>
                    ],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)'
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
