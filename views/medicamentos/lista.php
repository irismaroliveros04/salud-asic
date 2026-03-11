<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
      'titulo' => $title,
      'icono' => 'fas fa-pills'
    ]); ?>

    <div class="container-fluid barra-acciones">
      <div class="row">
        <div class="col-12">

          <div class="btn-group-capsule">

            <!-- Agregar Paciente -->
            <a href="/medicamentos/nuevo" class="btn-capsule btn-blue">
              <i class="fas fa-plus-circle"></i>
              <span>Agregar</span>
            </a>

            <!-- Generar  -->
            <a href="/medicamentos/reportes" class="btn-capsule btn-purple">
              <i class="fas fa-file"></i>
              <span>Generar Reportes</span>
            </a>

          </div>

        </div>
      </div>
    </div>



    <!-- Main content -->
    <div class="container-fluid">
      <div class="table-responsive">
        <table id="lista" class="table table-bordered table-striped text-center">
          <thead class="thead-dark">
            <tr>
              <th>Fecha</th>
              <th>Nombre</th>
              <th>Cédula</th>
              <th>Edad</th>
              <th>Sexo</th>
              <th>Hipertensión Arterial</th>
              <th>Dirección</th>
              <th>Medicamento</th>
              <th>Editar</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($lista as $entrega): ?>
              <tr>
                <td><?= date('d/m/Y', strtotime($entrega['fecha'])) ?></td>
                <td><?= strtolower($entrega['nombre']) ?></td>
                <td><?= htmlspecialchars($entrega['cedula']) ?></td>
                <td><?= $entrega['edad'] ?></td>
                <td><?= strtolower($entrega['sexo']) ?></td>
                <td><?= $entrega['hipertension_arterial'] ? 'Sí' : 'No' ?></td>
                <td><?= strtolower($entrega['direccion']) ?></td>
                <td><?= strtolower($entrega['medicamento']) ?></td>
                <td>
                  <?php if (!isset($_SESSION['medicamentos_id']) || $entrega['id'] != $_SESSION['medicamentos_id']): ?>
                    <a href="/medicamentos/editar/<?= $entrega['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                      <i class="far fa-edit"></i>
                    </a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>

          <tfoot>
            <tr>
              <th>Fecha</th>
              <th>Nombre</th>
              <th>Cédula</th>
              <th>Edad</th>
              <th>Sexo</th>
              <th>Hipertensión Arterial</th>
              <th>Dirección</th>
              <th>Medicamento</th>
              <th>Acción</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </section>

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