<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
        'titulo' => $title,
        'icono' => 'fas fa-file-medical'
    ]); ?>

<?php include __DIR__ . '/../salud_respiratoria/partials/tabs.php'; ?>

    <div class="container mt-4 mb-5">
      <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4">

          <form action="/ingreso/nuevo" method="POST" class="form-neon" autocomplete="off">
            <fieldset>
              <legend class="mb-4">
                <i class="far fa-address-card"></i> &nbsp; Información del Ingreso
              </legend>

              <div class="container-fluid">
                <div class="row g-4">

                  <!-- Serie P -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="serie_p" class="bmd-label-floating">Serie P</label>
                      <input 
                        type="text" 
                        class="form-control" 
                        name="serie_p" 
                        id="serie_p" 
                        maxlength="50" 
                        required>
                    </div>
                  </div>

                  <!-- Serie EP -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="serie_ep" class="bmd-label-floating">Serie EP</label>
                      <input 
                        type="text" 
                        class="form-control" 
                        name="serie_ep" 
                        id="serie_ep" 
                        maxlength="50" 
                        required>
                    </div>
                  </div>

                  <!-- Fecha -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="fecha">Fecha</label>
                      <input 
                        type="date" 
                        name="fecha" 
                        id="fecha" 
                        class="form-control" 
                        value="<?= date('Y-m-d') ?>" 
                        max="<?= date('Y-m-d') ?>" 
                        required>
                    </div>
                  </div>

                  <!-- ID Consolidado (oculto por ahora) -->
                  <input type="hidden" name="id_consolidados_salud" value="0">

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
