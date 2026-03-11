<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
      'titulo' => $title,
      'icono' => 'fas fa-lungs-virus'
    ]) ?>
    <?php include 'partials/tabs.php'; ?>

    <!-- Main content -->
    <div class="container mt-4 mb-5">
      <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4">

          <!-- Botón regresar -->
          <a href="/salud_respiratoria" class="btn btn-raised btn-dark btn-sm">
            <i class="fas fa-arrow-left"></i> &nbsp; Regresar
          </a>

          <!-- Formulario -->
          <form action="/salud_respiratoria/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">

            <fieldset>
              <legend class="mb-4"><i class="fas fa-lungs-virus"></i> &nbsp; Información del Censo Salud Respiratoria</legend>

              <div class="container-fluid">
                <div class="row g-4">

                  <!-- Seleccionar paciente -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="censo_paciente" class="bmd-label-floating">Paciente *</label>
                      <select class="form-control" id="censo_paciente" name="id_censo_paciente" required>
                        <option value="" disabled <?= empty($data['id_censo_paciente']) ? 'selected' : '' ?>>Seleccione una opción</option>
                        <?php foreach ($pacientes as $paciente): ?>
                          <option value="<?= $paciente['id'] ?>"
                            <?= (isset($data['id_censo_paciente']) && $data['id_censo_paciente'] == $paciente['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($paciente['nombre'] . ' ' . $paciente['apellido'] . ' - ' . $paciente['cedula']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>

                  <!-- Diagnóstico -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="diagnostico" class="bmd-label-floating">Diagnóstico *</label>
                      <input type="text" class="form-control" name="diagnostico" id="diagnostico"
                        value="<?= htmlspecialchars($data['diagnostico'] ?? '') ?>" required>
                    </div>
                  </div>


                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="tratamiento_actual" class="bmd-label-floating">Tratamiento Actual *</label>
                      <textarea class="form-control" name="tratamiento_actual" id="tratamiento_actual" rows="3" required><?= htmlspecialchars($data['tratamiento_actual'] ?? '') ?></textarea>
                    </div>
                  </div>


                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="observacion" class="bmd-label-floating">Observación</label>
                      <textarea class="form-control" name="observacion" id="observacion" rows="3"><?= htmlspecialchars($data['observacion'] ?? '') ?></textarea>
                    </div>
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="fecha">Fecha </label>
                      <input type="date" name="fecha" id="fecha" class="form-control"
                        max="<?= date('Y-m-d') ?>"
                        value="<?= htmlspecialchars($data['fecha'] ?? date('Y-m-d')) ?>" required>
                    </div>
                  </div>

                </div>
              </div>
            </fieldset>


            <div class="text-center mt-5">
              <button type="reset" class="btn btn-raised btn-secondary btn-sm">
                <i class="fas fa-paint-roller"></i> &nbsp; Limpiar
              </button>
              &nbsp;&nbsp;
              <button type="submit" class="btn btn-raised btn-info btn-sm">
                <i class="far fa-save"></i> &nbsp; Actualizar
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