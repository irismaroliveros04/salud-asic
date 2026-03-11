<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
      'titulo' => $title,
      'icono' => 'fas fa-stethoscope'
    ]); ?>

    <?php include 'partials/tabs.php'; ?>

    <div class="container mt-4 mb-5">
      <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4">

          <form action="/renal/nuevo" method="POST" class="form-neon" autocomplete="off">
            <fieldset>
              <legend class="mb-4"><i class="fas fa-kidney"></i> &nbsp; Censo Renal</legend>

              <div class="container-fluid">
                <div class="row g-4">

                  <!-- Seleccionar paciente -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="censo_paciente" class="bmd-label-floating">Paciente *</label>
                      <select class="form-control" id="censo_paciente" name="censo_paciente" required>
                        <option value="" selected disabled>Seleccione una opción</option>
                        <?php foreach ($pacientes as $paciente): ?>
                          <option value="<?= $paciente['id'] ?>">
                            <?= $paciente['nombre'] . ' ' . $paciente['apellido'] . ' - ' . $paciente['cedula'] ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>

                  <!-- Tipo de Diálisis -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="tipo_dialisis" class="bmd-label-floating">Tipo de Diálisis *</label>
                      <select class="form-control" name="tipo_dialisis" id="tipo_dialisis" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        <option value="hemodialisis">Hemodiálisis</option>
                        <option value="peritoneal">Peritoneal</option>
                      </select>
                    </div>
                  </div>

                  <!-- Etiología -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="etiologia" class="bmd-label-floating">Etiología *</label>
                      <input type="text" class="form-control" name="etiologia" id="etiologia" required>
                    </div>
                  </div>

                  <!-- Fecha Ingreso -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="fecha_ingreso" class="bmd-label-floating">Fecha de Ingreso</label>
                      <input type="date" class="form-control" name="fecha_ingreso" id="fecha_ingreso" max="<?= date('Y-m-d') ?>">
                    </div>
                  </div>

                  <!-- Fecha Egreso -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="fecha_egreso" class="bmd-label-floating">Fecha de Egreso</label>
                      <input type="date" class="form-control" name="fecha_egreso" id="fecha_egreso" max="<?= date('Y-m-d') ?>">
                    </div>
                  </div>

                  <!-- Causa de Egreso -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="causa_egreso" class="bmd-label-floating">Causa de Egreso</label>
                      <input type="text" class="form-control" name="causa_egreso" id="causa_egreso">
                    </div>
                  </div>

                 

                </div>
              </div>
            </fieldset>

            <div class="text-center mt-5">
            <!--   <button type="reset" class="btn btn-raised btn-secondary btn-sm">
                <i class="fas fa-paint-roller"></i> &nbsp; Limpiar
              </button>
              &nbsp;&nbsp;-->
              
              &nbsp;&nbsp;
              <button type="submit" class="btn btn-raised btn-info btn-sm">
                <i class="far fa-save"></i> &nbsp; Guardar
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>

    <?php if ($error): ?>
      <script>
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: '<?= htmlspecialchars($error) ?>',
          confirmButtonText: 'Aceptar'
        });
      </script>
    <?php endif; ?>

  </section>
</main>
