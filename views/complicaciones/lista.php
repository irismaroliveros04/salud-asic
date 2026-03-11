<main class="full-box main-container">
    <!-- Page content -->
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-heartbeat'
        ]); ?>

        <?php include __DIR__ . '/../cardiovascular/partials/tabs.php'; ?>

        <!-- Main content -->
        <div class="container-fluid">
            <div class="table-responsive">
                <table id="lista" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Infarto del Miocardio</th>
                            <th>Angina Inestable</th>
                            <th>Angina Estable</th>
                            <th>Angina Prinzmetal</th>
                            <th>Crisis Hipertensiva</th>
                            <th>Insuficiencia Cardiaca HTA</th>
                            <th>Edema Agudo Pulmonar</th>
                            <th>Accidente Cerebro Vascular</th>
                            <th>Fecha de Registro</th>

                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista as $complicacione): ?>
                            <tr>
                                <td><?= $complicacione['infarto_miocardio'] ?></td>
                                <td><?= $complicacione['angina_inestable'] ?></td>
                                <td><?= $complicacione['angina_estable'] ?></td>
                                <td><?= $complicacione['angina_prinzmetal'] ?></td>
                                <td><?= $complicacione['crisis_hipertensiva'] ?></td>
                                <td><?= $complicacione['insuficiencia_cardiaca_hta'] ?></td>
                                <td><?= $complicacione['edema_agudo_pulmonar'] ?></td>
                                <td><?= $complicacione['accidente_cerebro_vascular'] ?></td>
                                <td><?= $complicacione['fecha'] ?></td>

                                <td>
                                    <a href="/complicaciones/editar/<?= $complicacione['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                                        <i class="far fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Infarto del Miocardio</th>
                            <th>Angina Inestable</th>
                            <th>Angina Estable</th>
                            <th>Angina Prinzmetal</th>
                            <th>Crisis Hipertensiva</th>
                            <th>Insuficiencia Cardiaca HTA</th>
                            <th>Edema Agudo Pulmonar</th>
                            <th>Accidente Cerebro Vascular</th>
                            <th>Fecha de Registro</th>

                            <th>Editar</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <?php
        // Inicializar contadores
        $contador = [
            'infarto_miocardio' => 0,
            'angina_inestable' => 0,
            'angina_estable' => 0,
            'angina_prinzmetal' => 0,
            'crisis_hipertensiva' => 0,
            'insuficiencia_cardiaca_hta' => 0,
            'edema_agudo_pulmonar' => 0,
            'accidente_cerebro_vascular' => 0
        ];

        // Sumar los valores de cada complicación
        foreach ($lista as $c) {
            $contador['infarto_miocardio'] += intval($c['infarto_miocardio']);
            $contador['angina_inestable'] += intval($c['angina_inestable']);
            $contador['angina_estable'] += intval($c['angina_estable']);
            $contador['angina_prinzmetal'] += intval($c['angina_prinzmetal']);
            $contador['crisis_hipertensiva'] += intval($c['crisis_hipertensiva']);
            $contador['insuficiencia_cardiaca_hta'] += intval($c['insuficiencia_cardiaca_hta']);
            $contador['edema_agudo_pulmonar'] += intval($c['edema_agudo_pulmonar']);
            $contador['accidente_cerebro_vascular'] += intval($c['accidente_cerebro_vascular']);
        }
        ?>

        <!-- Gráfico resumen -->
        <div class="container mt-5 mb-5">
            <h4 class="text-center mb-4">Resumen de complicaciones</h4>
            <canvas id="cronicasChart" width="400" height="200"></canvas>
        </div>

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('cronicasChart').getContext('2d');

            const cronicasChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [
                        'Infarto del Miocardio',
                        'Angina Inestable',
                        'Angina Estable',
                        'Angina Prinzmetal',
                        'Crisis Hipertensiva',
                        'Insuficiencia Cardiaca HTA',
                        'Edema Agudo Pulmonar',
                        'Accidente Cerebro Vascular'
                    ],
                    datasets: [{
                        label: 'Cantidad de casos',
                        data: [
                            <?= $contador['infarto_miocardio'] ?>,
                            <?= $contador['angina_inestable'] ?>,
                            <?= $contador['angina_estable'] ?>,
                            <?= $contador['angina_prinzmetal'] ?>,
                            <?= $contador['crisis_hipertensiva'] ?>,
                            <?= $contador['insuficiencia_cardiaca_hta'] ?>,
                            <?= $contador['edema_agudo_pulmonar'] ?>,
                            <?= $contador['accidente_cerebro_vascular'] ?>
                        ],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.6)',
                            'rgba(54, 162, 235, 0.6)',
                            'rgba(255, 206, 86, 0.6)',
                            'rgba(75, 192, 192, 0.6)',
                            'rgba(153, 102, 255, 0.6)',
                            'rgba(255, 159, 64, 0.6)',
                            'rgba(99, 255, 132, 0.6)',
                            'rgba(255, 99, 255, 0.6)'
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

        <!-- DataTable -->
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
