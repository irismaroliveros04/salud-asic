<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
      'titulo' => $title,
      'icono' => 'fas fa-lungs-virus'
    ]); ?>

    <?php include 'partials/tabs.php'; ?>

    <div class="container mt-4 mb-5">
  <div class="card shadow-lg border-0 rounded-3">
    <div class="card-body p-4">

      <form action="/salud_respiratoria/guardar" method="POST" class="form-neon" autocomplete="off">
        <fieldset>
          <legend class="mb-4">
            <i class="fas fa-lungs-virus"></i> &nbsp; Censo Salud Respiratoria
          </legend>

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

              <!-- Diagnóstico -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="diagnostico" class="bmd-label-floating">Diagnóstico *</label>
                  <input type="text" 
                         class="form-control" 
                         name="diagnostico" 
                         id="diagnostico" 
                         required>
                </div>
              </div>

              <!-- Tratamiento Actual -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="tratamiento_actual" class="bmd-label-floating">Tratamiento Actual *</label>
                  <textarea class="form-control" 
                            name="tratamiento_actual" 
                            id="tratamiento_actual" 
                            rows="3" 
                            required></textarea>
                </div>
              </div>

              <!-- Observación -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="observacion" class="bmd-label-floating">Observación</label>
                  <textarea class="form-control" 
                            name="observacion" 
                            id="observacion" 
                            rows="3"></textarea>
                </div>
              </div>

              <!-- Fecha de Atención -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="fecha" class="bmd-label-floating">Fecha</label>
                  <input type="date" 
                         name="fecha" 
                         id="fecha" 
                         class="form-control"
                         value="<?= date('Y-m-d') ?>"
                         max="<?= date('Y-m-d') ?>"
                         required>
                </div>
              </div>

            </div>
          </div>
        </fieldset>

        <div class="text-center mt-5">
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