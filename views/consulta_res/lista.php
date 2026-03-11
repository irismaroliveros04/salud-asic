<main class="full-box main-container">
    <!-- Page content -->
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-lungs-virus'
        ]); ?>
        <?php include __DIR__ . '/../salud_respiratoria/partials/tabs.php'; ?>

        <!-- Main content -->
        <div class="container-fluid">
            <div class="table-responsive">
                <table id="lista" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Primera Consulta</th>
                            <th>Consulta Sucesiva</th>
                            <th>Fecha de Registro</th>
                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($consultas as $res): ?>
                            <tr>
                                <td><?= htmlspecialchars($res['primera']) ?></td>
                                <td><?= htmlspecialchars($res['sucesiva']) ?></td>
                                <td><?= htmlspecialchars($res['fecha']) ?></td>
                                <td>
                                    <a href="/consulta_res/editar/<?= $res['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                                        <i class="far fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Primera Consulta</th>
                            <th>Consulta Sucesiva</th>
                            <th>Fecha de Registro</th>
                            <th>Editar</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <?php
        // Sumar los valores de cada tipo de consulta
        $totalPrimera = 0;
        $totalSucesiva = 0;

        foreach ($consultas as $c) {
            $totalPrimera += intval($c['primera']);
            $totalSucesiva += intval($c['sucesiva']);
        }
        ?>

        <div class="container mt-5">
            <h4>Resumen de Consultas Respiratorias</h4>
            <canvas id="consultaChart" width="400" height="200"></canvas>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('consultaChart').getContext('2d');

            const consultaChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Primera Consulta', 'Consulta Sucesiva'],
                    datasets: [{
                        label: 'Cantidad',
                        data: [
                            <?= $totalPrimera ?>,
                            <?= $totalSucesiva ?>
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
                    order: [
                        [0, "desc"]
                    ],
                })
            })(jQuery);
        </script>

    </section>
</main>