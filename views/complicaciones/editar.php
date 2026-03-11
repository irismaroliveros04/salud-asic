 <main class="full-box main-container">
    <!-- Page content -->
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-heartbeat'  
        ]) ?>
 <!-- Main content -->
<?php include __DIR__ . '/../cardiovascular/partials/tabs.php'; ?>

  
<div class="container mt-4 mb-5">
  
  <div class="card shadow-lg border-0 rounded-3">
    
    <div class="card-body p-4">
      <a href="/complicaciones" class="btn btn-raised btn-dark btn-sm">
        <i class="fas fa-arrow-left"></i> &nbsp; Regresar
    </a>

      <form action="/complicaciones/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">
        <fieldset>
          <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información del paciente</legend>

          <div class="container-fluid">
            <div class="row g-4"> 



              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="infarto_miocardio" class="bmd-label-floating">Infarto del Miocardio</label>
                  <input type="number" class="form-control" name="infarto_miocardio" id="infarto_miocardio" value="<?= htmlspecialchars($data['infarto_miocardio']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="angina_inestable" class="bmd-label-floating">Angina Inestable</label>
                  <input type="number" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="form-control" name="angina_inestable" id="angina_inestable" maxlength="35" value="<?= htmlspecialchars($data['angina_inestable']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="angina_estable" class="bmd-label-floating">Angina Estable</label>
                  <input type="number" class="form-control" name="angina_estable" id="angina_estable" value="<?= htmlspecialchars($data['angina_estable']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="angina_prinzmetal" class="bmd-label-floating">Angina Prinzmetal</label>
                  <input type="number" class="form-control" name="angina_prinzmetal" id="angina_prinzmetal" value="<?= htmlspecialchars($data['angina_prinzmetal']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="crisis_hipertensiva" class="bmd-label-floating">Crisis Hipertensiva</label>
                  <input type="number" class="form-control" name="crisis_hipertensiva" id="crisis_hipertensiva" value="<?= htmlspecialchars($data['crisis_hipertensiva']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="insuficiencia_cardiaca_hta" class="bmd-label-floating">Insuficiencia Cardiaca HTA</label>
                  <input type="number" class="form-control" name="insuficiencia_cardiaca_hta" id="insuficiencia_cardiaca_hta" value="<?= htmlspecialchars($data['insuficiencia_cardiaca_hta']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="edema_agudo_pulmonar" class="bmd-label-floating">Edema Agudo Pulmonar</label>
                  <input type="number" class="form-control" name="edema_agudo_pulmonar" id="edema_agudo_pulmonar" value="<?= htmlspecialchars($data['edema_agudo_pulmonar']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="accidente_cerebro_vascular" class="bmd-label-floating">Accidente Cerebro Vascular</label>
                  <input type="number" class="form-control" name="accidente_cerebro_vascular" id="accidente_cerebro_vascular" value="<?= htmlspecialchars($data['accidente_cerebro_vascular']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-6">
    <div class="form-group">
        <label for="fecha" class="bmd-label-floating">Fecha de Registro</label>
        <input type="date" name="fecha" id="fecha" class="form-control" value="<?= $data['fecha'] ?>" required>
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
