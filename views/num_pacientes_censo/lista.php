<main class="full-box main-container">
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-user-injured'
        ]); ?>

        <?php include __DIR__ . '/../renal/partials/tabs.php'; ?>

        <div class="container-fluid">
            <div class="table-responsive">
                <table id="lista" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Consultas Primera M</th>
                            <th>Consultas Primera F</th>
                            <th>Consultas Sucesivas M</th>
                            <th>Consultas Sucesivas F</th>
                            <th>Fecha de Registro</th>
                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pacientes ?? [] as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['consultas_primera_m']) ?></td>
                            <td><?= htmlspecialchars($p['consultas_primera_f']) ?></td>
                            <td><?= htmlspecialchars($p['consultas_sucesivas_m']) ?></td>
                            <td><?= htmlspecialchars($p['consultas_sucesivas_f']) ?></td>
                            <td><?= htmlspecialchars($p['fecha']) ?></td>
                            <td>
                                <a href="/num_pacientes_censo/editar/<?= $p['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                                    <i class="far fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Consultas Primera M</th>
                            <th>Consultas Primera F</th>
                            <th>Consultas Sucesivas M</th>
                            <th>Consultas Sucesivas F</th>
                            <th>Fecha de Registro</th>
                            <th>Editar</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Contar totales -->
        <?php
        $contador = [
            'consultas_primera_m' => 0,
            'consultas_primera_f' => 0,
            'consultas_sucesivas_m' => 0,
            'consultas_sucesivas_f' => 0
        ];

        foreach ($pacientes ?? [] as $p) {
            foreach ($contador as $key => $val) {
                $contador[$key] += intval($p[$key]);
            }
        }
        ?>

        <div class="container mt-5">
            <h4>Resumen de Pacientes por Tipo de Consulta</h4>
            <canvas id="pacientesChart" width="400" height="200"></canvas>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        const ctx = document.getElementById('pacientesChart').getContext('2d');
        const pacientesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    'Consultas Primera M',
                    'Consultas Primera F',
                    'Consultas Sucesivas M',
                    'Consultas Sucesivas F'
                ],
                datasets: [{
                    label: 'Cantidad',
                    data: [
                        <?= $contador['consultas_primera_m'] ?>,
                        <?= $contador['consultas_primera_f'] ?>,
                        <?= $contador['consultas_sucesivas_m'] ?>,
                        <?= $contador['consultas_sucesivas_f'] ?>
                    ],
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)'
                    ],
                    borderColor: [
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 99, 132, 1)',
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
