<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
      'titulo' => $title,
      'icono' => 'fas fa-sign-out-alt'
    ]); ?>

    <?php include __DIR__ . '/../salud_respiratoria/partials/tabs.php'; ?>

    <div class="container mt-4 mb-5">
      <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4">

          <form action="/egreso/nuevo" method="POST" class="form-neon" autocomplete="off">
            <fieldset>
              <legend class="mb-4">
                <i class="far fa-address-card"></i> &nbsp; Información del Egreso
              </legend>

              <div class="container-fluid">
                <div class="row g-4">

                  <!-- Curación -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="curacion" class="bmd-label-floating">Curación</label>
                      <input type="number" class="form-control" name="curacion" id="curacion"

                        required>
                    </div>
                  </div>

                  <!-- Defunción -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="defuncion" class="bmd-label-floating">Defunción</label>
                      <input type="number" class="form-control" name="defuncion" id="defuncion" required>
                    </div>
                  </div>

                  <!-- Abandono -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="abandono" class="bmd-label-floating">Abandono</label>
                      <input type="number" class="form-control" name="abandono" id="abandono" required>
                    </div>
                  </div>

                  <!-- Transferencia -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="transferencia" class="bmd-label-floating">Transferencia</label>
                      <input type="number" class="form-control" name="transferencia" id="transferencia" required>
                    </div>
                  </div>

                  <!-- Fracasos -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="fracasos" class="bmd-label-floating">Fracasos</label>
                      <input type="number" class="form-control" name="fracasos" id="fracasos" required>
                    </div>
                  </div>

                  <!-- Fecha -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="fecha">Fecha</label>
                      <input type="date" name="fecha" id="fecha" class="form-control" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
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

    <?php if (!empty($error)): ?>
      <script>
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: '<?= html($error) ?>',
          confirmButtonText: 'Aceptar'
        });
      </script>
    <?php endif; ?>

  </section>
</main>