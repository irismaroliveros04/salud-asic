<main class="full-box main-container">
    <!-- Page content -->
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title, 
            'icono' => 'fas fa-syringe'
        ]); ?>
        <?php include __DIR__ . '/../cardiovascular/partials/tabs.php'; ?>

        <!-- Main content -->
        <div class="container-fluid">
            <div class="table-responsive">
                <table id="lista" class="table table-bordered table-striped text-center">
                    <thead class="thead-dark">
                        <tr>
                            <th>Cardiopatía Isquémica Crónica</th>
                            <th>Nefropatía Hipertensiva</th>
                            <th>Arritmias</th>
                            <th>Valvulopatía</th>
                            <th>Miocardiopatía Dilatada</th>
                            <th>Fecha de Registro</th>

                            <th>Editar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cronicas as $cronica): ?>
                        <tr>
                            <td><?= htmlspecialchars($cronica['cardiopatia_isquemica_cronica']) ?></td>
                            <td><?= strtolower($cronica['nefropatia_hipertensiva']) ?></td>
                            <td><?= strtolower($cronica['arritmias']) ?></td>
                            <td><?= $cronica['valvulopatia'] ?></td>
                            <td><?= $cronica['miocardiopatia_dilatada'] ?></td>
                            <td><?= $cronica['fecha'] ?></td>

                            <td>
                                <a href="/cronicas/editar/<?= $cronica['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                                    <i class="far fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Cardiopatía Isquémica Crónica</th>
                            <th>Nefropatía Hipertensiva</th>
                            <th>Arritmias</th>
                            <th>Valvulopatía</th>
                            <th>Miocardiopatía Dilatada</th>
                            <th>Fecha de Registro</th>

                            <th>Editar</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

       
       <?php
// Sumar los valores de cada complicación
$contador = [
    'cardiopatia_isquemica_cronica' => 0,
    'nefropatia_hipertensiva' => 0,
    'arritmias' => 0,
    'valvulopatia' => 0,
    'miocardiopatia_dilatada' => 0
];

foreach ($cronicas as $c) {
    $contador['cardiopatia_isquemica_cronica'] += intval($c['cardiopatia_isquemica_cronica']);
    $contador['nefropatia_hipertensiva'] += intval($c['nefropatia_hipertensiva']);
    $contador['arritmias'] += intval($c['arritmias']);
    $contador['valvulopatia'] += intval($c['valvulopatia']);
    $contador['miocardiopatia_dilatada'] += intval($c['miocardiopatia_dilatada']);
}
        ?>

        <div class="container mt-5">
            <h4>Resumen de complicaciones</h4>
            <canvas id="cronicasChart" width="400" height="200"></canvas>
        </div>

        

        <!-- Chart.js CDN -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        const ctx = document.getElementById('cronicasChart').getContext('2d');

        const cronicasChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [
                    'Cardiopatía Isquémica',
                    'Nefropatía Hipertensiva',
                    'Arritmias',
                    'Valvulopatía',
                    'Miocardiopatía Dilatada'
                ],
                datasets: [{
                    label: 'Cantidad de casos',
                    data: [
                        <?= $contador['cardiopatia_isquemica_cronica'] ?>,
                        <?= $contador['nefropatia_hipertensiva'] ?>,
                        <?= $contador['arritmias'] ?>,
                        <?= $contador['valvulopatia'] ?>,
                        <?= $contador['miocardiopatia_dilatada'] ?>
                    ],
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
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
