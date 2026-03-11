<main class="full-box main-container">
    <!-- Page content -->
    <section class="full-box page-content">
        <?= $this->fetch('./header.php' , [
            'titulo' => $title, 
            'icono' => 'fas fa-lungs-virus'
        ]); ?>

        <?php include 'partials/tabs.php'; ?>

        <!-- Main content -->
        <div class="container-fluid">
          <div class="table-responsive">
            <table id="lista" class="table table-bordered table-striped text-center">
              <thead class="thead-dark">
                <tr>
                  <th>Cédula</th>
                  <th>Nombre</th>
                  <th>Apellido</th>
                  <th>Fecha de Nacimiento</th>
                  <th>Edad</th>
                  <th>Sexo</th>
                  <th>Dirección</th>
                  <th>Diagnóstico</th>
                  <th>Tratamiento Actual</th>
                  <th>Observación</th>
                  <th>Fecha de atencion</th>

                  <th>Editar</th>
                </tr>
              </thead>

              <tbody>
                <?php foreach ($lista as $item): ?>
                 <tr>
                      <td><?= htmlspecialchars($item['cedula']) ?></td>
                      <td><?= htmlspecialchars($item['nombre']) ?></td>
                      <td><?= htmlspecialchars($item['apellido']) ?></td>
                      <td><?= htmlspecialchars($item['fecha_nacimiento']) ?></td>
                      <td><?= htmlspecialchars($item['edad']) ?></td>
                      <td><?= htmlspecialchars($item['sexo']) ?></td>
                      <td><?= htmlspecialchars($item['direccion']) ?></td>
                      <td><?= htmlspecialchars($item['diagnostico']) ?></td>
                      <td><?= htmlspecialchars($item['tratamiento_actual']) ?></td>
                      <td><?= htmlspecialchars($item['observacion']) ?></td>
                      <td><?= htmlspecialchars($item['fecha'] ?? '') ?></td>


                      <td>
                        <a href="/salud_respiratoria/editar/<?= $item['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                          <i class="far fa-edit"></i>
                        </a>
                      </td>
                    </tr>
                <?php endforeach; ?>
              </tbody>

              <tfoot>
                <tr>
                  <th>Cédula</th>
                  <th>Nombre</th>
                  <th>Apellido</th>
                  <th>Fecha de Nacimiento</th>
                  <th>Edad</th>
                  <th>Sexo</th>
                  <th>Dirección</th>
                  <th>Diagnóstico</th>
                  <th>Tratamiento Actual</th>
                  <th>Observación</th>
                  <th>Fecha de atencion</th>

                  <th>Editar</th>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>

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
</main>
