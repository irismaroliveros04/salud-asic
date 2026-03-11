<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
        'titulo' => $title,
        'icono' => 'fas fa-history'
    ]); ?>

    <div class="container-fluid barra-acciones">
    <div class="row">
        <div class="col-12">
            
            <div class="btn-group-capsule">


                <a href="/historial/reporte" class="btn-capsule btn-purple">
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
              <th>Cédula</th>
              <th>Nombre</th>
              <th>Apellido</th>
              <th>Acción</th>
              <th>Fecha</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($lista as $accion): ?>
            <tr>
              <td><?= htmlspecialchars($accion['cedula']) ?></td>
              <td><?= strtolower($accion['nombre']) ?></td>
              <td><?= strtolower($accion['apellido']) ?></td>
              <td><?= strtolower($accion['accion']) ?></td>
              <td><?= formatoFecha($accion['fecha']) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>

          <tfoot>
            <tr>
              <th>Cédula</th>
              <th>Nombre</th>
              <th>Apellido</th>
              <th>Acción</th>
              <th>Fecha</th>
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


