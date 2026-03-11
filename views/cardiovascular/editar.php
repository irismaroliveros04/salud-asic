<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
      'titulo' => $title,
      'icono' => 'fas fa-heartbeat'
    ]) ?>
    <?php include 'partials/tabs.php'; ?>


    <!-- Main content -->
    <div class="container mt-4 mb-5">
      <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4">

          <a href="/cardiovascular" class="btn btn-raised btn-dark btn-sm">
            <i class="fas fa-arrow-left"></i> &nbsp; Regresar
          </a>

          <!-- Formulario -->
          <form action="/cardiovascular/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">
            <fieldset>
              <legend class="mb-4"><i class="fas fa-stethoscope"></i> &nbsp; Información del Censo Cardiovascular</legend>

              <div class="container-fluid">
                <div class="row g-4">

                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="censo_paciente" class="bmd-label-floating">Paciente *</label>
                      <select class="form-control" id="censo_paciente" name="censo_paciente" required>
                        <option value="" disabled>Seleccione una opción</option>
                        <?php foreach ($pacientes as $paciente): ?>
                          <option value="<?= $paciente['id'] ?>"
                            <?= ($data['censo_paciente'] == $paciente['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($paciente['nombre'] . ' ' . $paciente['apellido'] . ' - ' . $paciente['cedula']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                  </div>

                  <!-- Clasificación HTA -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="clasificacion_hta" class="bmd-label-floating">Clasificación HTA</label>
                      <select class="form-control" name="clasificacion_hta" id="clasificacion_hta" required>
                        <option value="" disabled>Seleccione una opción</option>
                        <option <?= $data['clasificacion_hta'] == 'estadio_uno' ? 'selected' : '' ?> value="estadio_uno">Estadio I</option>
                        <option <?= $data['clasificacion_hta'] == 'estadio_dos' ? 'selected' : '' ?> value="estadio_dos">Estadio II</option>
                      </select>
                    </div>
                  </div>

                  <!-- Complicaciones -->
                  <div class="col-12">
                    <div class="form-group">
                      <label for="complicaciones" class="bmd-label-floating">Complicaciones</label>
                      <textarea class="form-control" name="complicaciones" id="complicaciones" rows="2"><?= htmlspecialchars($data['complicaciones']) ?></textarea>
                    </div>
                  </div>

                  <!-- Medicamentos -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="medicamentos" class="bmd-label-floating">Medicamentos</label>
                      <input type="text" class="form-control" name="medicamentos" id="medicamentos"
                        value="<?= htmlspecialchars($data['medicamentos']) ?>">
                    </div>
                  </div>

                  <!-- Dosis -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="dosis" class="bmd-label-floating">Dosis</label>
                      <input type="text" class="form-control" name="dosis" id="dosis"
                        value="<?= htmlspecialchars($data['dosis']) ?>">
                    </div>
                  </div>

                  <!-- Municipio -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="municipio" class="bmd-label-floating">Municipio *</label>
                      <select class="form-control" name="municipio" id="municipio" required>
                        <option value="" disabled>Seleccione una opción</option>
                        <option <?= $data['municipio'] == 'bermudez' ? 'selected' : '' ?> value="bermudez">Bermúdez</option>
                      </select>
                    </div>
                  </div>

                  <!-- Centro de Salud -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="centro_salud" class="bmd-label-floating">Centro de Salud *</label>
                      <select class="form-control" name="centro_salud" id="centro_salud" required>
                        <option value="" disabled>Seleccione una opción</option>
                        <option <?= $data['centro_salud'] == 'hospital' ? 'selected' : '' ?> value="hospital">H.S.A.D.</option>
                        <option <?= $data['centro_salud'] == 'amb_pachico' ? 'selected' : '' ?> value="amb_pachico">Ambulatorio Pachico Aguilera</option>
                        <option <?= $data['centro_salud'] == 'h.s.a.d' ? 'selected' : '' ?> value="h.s.a.d">Ambulatorio Charallave</option>
                      </select>
                    </div>
                  </div>

                  <!-- Observaciones -->
                  <div class="col-12">
                    <div class="form-group">
                      <label for="observaciones" class="bmd-label-floating">Observaciones</label>
                      <textarea class="form-control" name="observaciones" id="observaciones" rows="3"><?= htmlspecialchars($data['observaciones']) ?></textarea>
                    </div>
                  </div>

                  <!-- Fecha -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="fecha" class="bmd-label-floating">Fecha*</label>
                      <input type="date"
                        class="form-control"
                        name="fecha"
                        id="fecha"
                        value="<?= htmlspecialchars($data['fecha']) ?>"
                        max="<?= date('Y-m-d') ?>"
                        required>
                      <small class="text-muted">La fecha no puede ser futura.</small>
                    </div>
                  </div>


                </div>
              </div>
            </fieldset>

            <!-- Botones -->
            <div class="text-center mt-5">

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