<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
        'titulo' => $title,
        'icono' => 'fas fa-file-medical'
    ]) ?>

<?php include __DIR__ . '/../salud_respiratoria/partials/tabs.php'; ?>

    <div class="container mt-4 mb-5">
      <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body p-4">
          <a href="/ingreso" class="btn btn-raised btn-dark btn-sm">
            <i class="fas fa-arrow-left"></i> &nbsp; Regresar
          </a>

          <form action="/ingreso/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">
            <fieldset>
              <legend class="mb-4">
                <i class="far fa-address-card"></i> &nbsp; Información del Ingreso
              </legend>

              <div class="container-fluid">
                <div class="row g-4">

                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="serie_ep" class="bmd-label-floating">Serie EP</label>
                      <input type="text" 
                             class="form-control" 
                             name="serie_p" 
                             id="serie_p" 
                             maxlength="20"
                             value="<?= htmlspecialchars($data['serie_p']) ?>" 
                             required>
                    </div>
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="numero_ep" class="bmd-label-floating">Número EP</label>
                      <input type="text" 
                             class="form-control" 
                             name="serie_ep" 
                             id="serie_ep" 
                             maxlength="20"
                             value="<?= htmlspecialchars($data['serie_ep']) ?>" 
                             required>
                    </div>
                  </div>

                  <!-- Fecha -->
                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="fecha">Fecha</label>
                      <input type="date" 
                             name="fecha" 
                             id="fecha" 
                             class="form-control" 
                             value="<?= htmlspecialchars($data['fecha']) ?>" 
                             max="<?= date('Y-m-d') ?>" 
                             required>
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
