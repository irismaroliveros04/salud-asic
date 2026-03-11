<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
        'titulo' => $title,
        'icono' => 'fas fa-sign-out-alt'
    ]) ?>

    <?php include __DIR__ . '/../salud_respiratoria/partials/tabs.php'; ?>

    <div class="container mt-4 mb-5">
      <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4">
          <a href="/egreso" class="btn btn-raised btn-dark btn-sm">
            <i class="fas fa-arrow-left"></i> &nbsp; Regresar
          </a>

          <form action="/egreso/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">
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
                      <input 
                        type="number" 
                        class="form-control" 
                        name="curacion" 
                        id="curacion" 
                        min="0" 
                        value="<?= htmlspecialchars($data['curacion']) ?>" 
                        required>
                    </div>
                  </div>

                  <!-- Defunción -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="defuncion" class="bmd-label-floating">Defunción</label>
                      <input 
                        type="number" 
                        class="form-control" 
                        name="defuncion" 
                        id="defuncion" 
                        min="0" 
                        value="<?= htmlspecialchars($data['defuncion']) ?>" 
                        required>
                    </div>
                  </div>

                  <!-- Abandono -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="abandono" class="bmd-label-floating">Abandono</label>
                      <input 
                        type="number" 
                        class="form-control" 
                        name="abandono" 
                        id="abandono" 
                        min="0" 
                        value="<?= htmlspecialchars($data['abandono']) ?>" 
                        required>
                    </div>
                  </div>

                  <!-- Transferencia -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="transferencia" class="bmd-label-floating">Transferencia</label>
                      <input 
                        type="number" 
                        class="form-control" 
                        name="transferencia" 
                        id="transferencia" 
                        min="0" 
                        value="<?= htmlspecialchars($data['transferencia']) ?>" 
                        required>
                    </div>
                  </div>

                  <!-- Fracasos -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="fracasos" class="bmd-label-floating">Fracasos</label>
                      <input 
                        type="number" 
                        class="form-control" 
                        name="fracasos" 
                        id="fracasos" 
                        min="0" 
                        value="<?= htmlspecialchars($data['fracasos']) ?>" 
                        required>
                    </div>
                  </div>

                  <!-- Fecha -->
                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="fecha">Fecha</label>
                      <input 
                        type="date" 
                        name="fecha" 
                        id="fecha" 
                        class="form-control" 
                        value="<?= htmlspecialchars($data['fecha']) ?>" 
                        max="<?= date('Y-m-d') ?>" 
                        required>
                    </div>
                  </div>

                  <!-- ID Consolidado oculto -->
                  <input type="hidden" name="id_consolidados_salud" value="<?= htmlspecialchars($data['id_consolidados_salud']) ?>">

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

    <?php if ($error): ?>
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
