<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
      'titulo' => $title,
      'icono' => 'fas fa-kidney'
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
              <th>Tipo Diálisis</th>
              <th>Etiología</th>
              <th>Fecha Ingreso</th>
              <th>Fecha Egreso</th>
              <th>Causa Egreso</th>
              <th>Editar</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($lista as $renal): ?>
              <tr>
                <td><?= htmlspecialchars($renal['cedula'] ?? '') ?></td>
                <td><?= htmlspecialchars($renal['nombre'] ?? '') ?></td>
                <td><?= htmlspecialchars($renal['apellido'] ?? '') ?></td>
                <td><?= htmlspecialchars($renal['fecha_nacimiento'] ?? '') ?></td>
                <td><?= htmlspecialchars($renal['edad'] ?? '') ?></td>
                <td><?= htmlspecialchars($renal['sexo'] ?? '') ?></td>
                <td><?= htmlspecialchars($renal['direccion'] ?? '') ?></td>
                <td><?= htmlspecialchars($renal['tipo_dialisis'] ?? '') ?></td>
                <td><?= htmlspecialchars($renal['etiologia'] ?? '') ?></td>
                <td><?= htmlspecialchars($renal['fecha_ingreso'] ?? '') ?></td>
                <td><?= htmlspecialchars($renal['fecha_egreso'] ?? '') ?></td>
                <td><?= htmlspecialchars($renal['causa_egreso'] ?? '') ?></td>
                <td>
                  <a href="/renal/editar/<?= $renal['id'] ?? '' ?>" class="btn btn-success btn-sm" title="Editar">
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
              <th>Tipo Diálisis</th>
              <th>Etiología</th>
              <th>Fecha Ingreso</th>
              <th>Fecha Egreso</th>
              <th>Causa Egreso</th>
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