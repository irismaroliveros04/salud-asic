<main class="full-box main-container">
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-file-medical'
        ]); ?>

        <?php include __DIR__ . '/../salud_respiratoria/partials/tabs.php'; ?>

        <div class="container-fluid">
            <div class="table-responsive">
                <table id="lista" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Serie P</th>
                            <th>Serie EP</th>
                            <th>Fecha</th>
                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ingresos as $res): ?>
                            <tr>
                                <td><?= htmlspecialchars($res['serie_p']) ?></td>
                                <td><?= htmlspecialchars($res['serie_ep']) ?></td>
                                <td><?= htmlspecialchars($res['fecha']) ?></td>
                                <td>
                                    <a href="/ingreso/editar/<?= $res['id'] ?>" 
                                       class="btn btn-success btn-sm">
                                        <i class="far fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Serie P</th>
                            <th>Serie EP</th>
                            <th>Fecha</th>
                            <th>Editar</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <?php
        // SUMAR LOS VALORES NUMÉRICOS
        $totalSerieP = 0;
        $totalSerieEP = 0;

        foreach ($ingresos as $ing) {
            $totalSerieP += intval($ing['serie_p']);
            $totalSerieEP += intval($ing['serie_ep']);
        }
        ?>

        <div class="container mt-5">
            <h4>Resumen de Ingresos</h4>
            <canvas id="ingresoChart" width="400" height="200"></canvas>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('ingresoChart').getContext('2d');

            const ingresoChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Serie P', 'Serie EP'],
                    datasets: [{
                        label: 'Total acumulado',
                        data: [
                            <?= $totalSerieP ?>,
                            <?= $totalSerieEP ?>
                        ],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.6)',
                            'rgba(75, 192, 192, 0.6)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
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
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        </script>

        <script>
            (function($) {
                new DataTable("#lista", {
                    language: datatables_espanol,
                    order: [
                        [2, "desc"]
                    ],
                })
            })(jQuery);
        </script>

    </section>
</main>
