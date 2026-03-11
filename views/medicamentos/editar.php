<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
      'titulo' => $title,
      'icono' => 'fas fa-pills'
    ]) ?>
    <!-- Main content -->

    <div class="container mt-4 mb-5">

      <div class="card shadow-lg border-0 rounded-3">

        <div class="card-body p-4">
          <a href="/medicamentos" class="btn btn-raised btn-dark btn-sm">
            <i class="fas fa-arrow-left"></i> &nbsp; Regresar
          </a>

          <form action="/medicamentos/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">
            <fieldset>
              <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información del paciente</legend>

              <div class="container-fluid">
                <div class="row g-4">

                  <!-- Fecha -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="fecha" class="bmd-label-floating">Fecha *</label>
                      <input type="date" class="form-control" name="fecha" id="fecha" min="<?= date('Y-m-d'); ?>" value="<?= htmlspecialchars($data['fecha'] ?? date('Y-m-d')); ?>" required>
                    </div>
                  </div>

                  <!-- Nombre -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="nombre" class="bmd-label-floating">Nombre *</label>
                      <input type="text" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="form-control" name="nombre" id="nombre" maxlength="35" value="<?= htmlspecialchars($data['nombre']) ?>" required>
                    </div>
                  </div>

                  <!-- Apellido -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="apellido" class="bmd-label-floating">Apellido *</label>
                      <input type="text" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="form-control" name="apellido" id="apellido" maxlength="35" value="<?= htmlspecialchars($data['apellido']) ?>" required>
                    </div>
                  </div>

                  <!-- Cédula -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="cedula" class="bmd-label-floating">Cédula</label>
                      <input type="text" pattern="[0-9]{5,10}" class="form-control" name="cedula" id="cedula" maxlength="20" value="<?= htmlspecialchars($data['cedula']) ?>" required>
                    </div>
                  </div>

                  <!-- Edad -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="edad" class="bmd-label-floating">Edad *</label>
                      <input type="number" class="form-control" name="edad" id="edad" min="0" max="120" value="<?= htmlspecialchars($data['edad']) ?>" required>
                    </div>
                  </div>

                  <!-- Sexo -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="sexo" class="bmd-label-floating">Sexo *</label>
                      <select class="form-control" name="sexo" id="sexo" required>
                        <option value="" disabled>Seleccione una opción</option>
                        <option <?= $data['sexo'] == 'femenino' ? 'selected' : '' ?> value="femenino">Femenino</option>
                        <option <?= $data['sexo'] == 'masculino' ? 'selected' : '' ?> value="masculino">Masculino</option>
                        <option <?= $data['sexo'] == 'otro' ? 'selected' : '' ?> value="otro">Otro</option>
                      </select>
                    </div>
                  </div>

                  <!-- Hipertensión Arterial -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="hipertension_arterial" class="bmd-label-floating">¿Tiene Hipertensión Arterial? *</label>
                      <select class="form-control" name="hipertension_arterial" id="hipertension_arterial" required>
                        <option value="" disabled>Seleccione una opción</option>
                        <option <?= $data['hipertension_arterial'] == 'si' ? 'selected' : '' ?> value="si">Sí</option>
                        <option <?= $data['hipertension_arterial'] == 'no' ? 'selected' : '' ?> value="no">No</option>
                      </select>
                    </div>
                  </div>

                  <!-- Dirección -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="direccion" class="bmd-label-floating">Dirección *</label>
                      <input type="text" class="form-control" name="direccion" id="direccion" maxlength="150" value="<?= htmlspecialchars($data['direccion']) ?>" required>
                    </div>
                  </div>

                  <!-- Medicamento -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="medicamento" class="bmd-label-floating">Medicamento *</label>
                      <input type="text" class="form-control" name="medicamento" id="medicamento" maxlength="100" value="<?= htmlspecialchars($data['medicamento']) ?>" required>
                    </div>
                  </div>

                </div>
              </div>
            </fieldset>


            <div class="text-center mt-5">

              <button type="submit" class="btn btn-raised btn-info btn-sm">
                <i class="far fa-save"></i> &nbsp; Actualizar
              </button>
            </div>

          </form>

        </div>
      </div>
    </div>

  </section>
  <?php if ($error): ?>
    <script>
      Swal.fire({
        type: 'error',
        title: 'Oops...',
        text: '<?= html($error) ?>',
        confirmButtonText: 'Aceptar'
      });
    </script>
  <?php endif; ?>
</main>