 <main class="full-box main-container">
    <!-- Page content -->
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-heart-broken'  
        ]) ?>
 <!-- Main content -->
<?php include __DIR__ . '/../cardiovascular/partials/tabs.php'; ?>

  
<div class="container mt-4 mb-5">
  
  <div class="card shadow-lg border-0 rounded-3">
    
    <div class="card-body p-4">
      <a href="/riesgo" class="btn btn-raised btn-dark btn-sm">
        <i class="fas fa-arrow-left"></i> &nbsp; Regresar
    </a>

      <form action="/riesgo/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">
        <fieldset>
          <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información del paciente</legend>

          <div class="container-fluid">
            <div class="row g-4"> 

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="total_m" class="bmd-label-floating">Total Masculino</label>
                  <input type="number" class="form-control" name="total_m" id="total_m" value="<?= htmlspecialchars($data['total_m']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="total_f" class="bmd-label-floating">Total Femenino</label>
                  <input type="number" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="form-control" name="total_f" id="total_f" maxlength="35" value="<?= htmlspecialchars($data['total_f']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="consulta_primera" class="bmd-label-floating">Consulta de Primera </label>
                  <input type="number" class="form-control" name="consulta_primera" id="consulta_primera" value="<?= htmlspecialchars($data['consulta_primera']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="consulta_sucesivas" class="bmd-label-floating">Consulta Sucesivas </label>
                  <input type="number" class="form-control" name="consulta_sucesivas" id="consulta_sucesivas" value="<?= htmlspecialchars($data['consulta_sucesivas']) ?>" >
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
