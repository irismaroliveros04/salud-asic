<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
      'titulo' => $title,
      'icono' => 'fas fa-heartbeat'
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
              <th>Dirección</th>
              <th>Sexo</th>
              <th>clasificacion HTA</th>
              <th>Complicaciones</th>
              <th>Medicamento</th>
              <th>Dosis</th>
              <th>Municipio</th>
              <th>Centro de Salud</th>
              <th>Observaciones</th>
              <th>Fecha</th>
              <th>Editar</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($lista as $cardio): ?>
              <tr>
                <td><?= htmlspecialchars($cardio['cedula']) ?></td>
                <td><?= htmlspecialchars($cardio['nombre']) ?></td>
                <td><?= htmlspecialchars($cardio['apellido']) ?></td>
                <td><?= htmlspecialchars($cardio['fecha_nacimiento']) ?></td>
                <td><?= htmlspecialchars($cardio['edad']) ?></td>
                <td><?= htmlspecialchars($cardio['sexo']) ?></td>
                <td><?= htmlspecialchars($cardio['direccion']) ?></td>
                <td><?= htmlspecialchars($cardio['clasificacion_hta']) ?></td>
                <td><?= htmlspecialchars($cardio['complicaciones']) ?></td>
                <td><?= htmlspecialchars($cardio['medicamentos']) ?></td>
                <td><?= htmlspecialchars($cardio['dosis']) ?></td>
                <td><?= htmlspecialchars($cardio['municipio']) ?></td>
                <td><?= htmlspecialchars($cardio['centro_salud']) ?></td>
                <td><?= htmlspecialchars($cardio['observaciones']) ?></td>
                <td><?= htmlspecialchars($cardio['fecha'] ?? '') ?></td>


                <td>
                  <a href="/cardiovascular/editar/<?= $cardio['id'] ?>" class="btn btn-success btn-sm" title="Editar">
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
              <th>Dirección</th>
              <th>Sexo</th>
              <th>clasificacion HTA</th>
              <th>Complicaciones</th>
              <th>Medicamento</th>
              <th>Dosis</th>
              <th>Municipio</th>
              <th>Centro de Salud</th>
              <th>Observaciones</th>
              <th>Fecha</th>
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