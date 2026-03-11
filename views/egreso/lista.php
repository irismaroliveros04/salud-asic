<main class="full-box main-container">
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-sign-out-alt'
        ]); ?>

        <?php include __DIR__ . '/../salud_respiratoria/partials/tabs.php'; ?>

        <div class="container-fluid">
            <div class="table-responsive">
                <table id="lista" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Curación</th>
                            <th>Defunción</th>
                            <th>Abandono</th>
                            <th>Transferencia</th>
                            <th>Fracasos</th>
                            <th>Fecha</th>
                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($egresos as $res): ?>
                            <tr>
                                <td><?= htmlspecialchars($res['curacion']) ?></td>
                                <td><?= htmlspecialchars($res['defuncion']) ?></td>
                                <td><?= htmlspecialchars($res['abandono']) ?></td>
                                <td><?= htmlspecialchars($res['transferencia']) ?></td>
                                <td><?= htmlspecialchars($res['fracasos']) ?></td>
                                <td><?= htmlspecialchars($res['fecha']) ?></td>
                                <td>
                                    <a href="/egreso/editar/<?= $res['id'] ?>" 
                                       class="btn btn-success btn-sm">
                                        <i class="far fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Curación</th>
                            <th>Defunción</th>
                            <th>Abandono</th>
                            <th>Transferencia</th>
                            <th>Fracasos</th>
                            <th>Fecha</th>
                            <th>Editar</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <?php
        // SUMAR LOS VALORES NUMÉRICOS
        $totalCuracion = 0;
        $totalDefuncion = 0;
        $totalAbandono = 0;
        $totalTransferencia = 0;
        $totalFracasos = 0;

        foreach ($egresos as $eg) {
            $totalCuracion += intval($eg['curacion']);
            $totalDefuncion += intval($eg['defuncion']);
            $totalAbandono += intval($eg['abandono']);
            $totalTransferencia += intval($eg['transferencia']);
            $totalFracasos += intval($eg['fracasos']);
        }
        ?>

        <div class="container mt-5">
            <h4>Resumen de Egresos</h4>
            <canvas id="egresoChart" width="400" height="200"></canvas>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('egresoChart').getContext('2d');

            const egresoChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Curación', 'Defunción', 'Abandono', 'Transferencia', 'Fracasos'],
                    datasets: [{
                        label: 'Total acumulado',
                        data: [
                            <?= $totalCuracion ?>,
                            <?= $totalDefuncion ?>,
                            <?= $totalAbandono ?>,
                            <?= $totalTransferencia ?>,
                            <?= $totalFracasos ?>
                        ],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.6)',
                            'rgba(255, 99, 132, 0.6)',
                            'rgba(255, 206, 86, 0.6)',
                            'rgba(75, 192, 192, 0.6)',
                            'rgba(153, 102, 255, 0.6)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)'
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
                        [5, "desc"]
                    ],
                })
            })(jQuery);
        </script>

    </section>
</main>
