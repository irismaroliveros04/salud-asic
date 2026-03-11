 <main class="full-box main-container">
    <!-- Page content -->
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-chart-bar'  
        ]) ?>
 <!-- Main content -->
<?php include __DIR__ . '/../cardiovascular/partials/tabs.php'; ?>

  
<div class="container mt-4 mb-5">
  
  <div class="card shadow-lg border-0 rounded-3">
    
    <div class="card-body p-4">
      <a href="/total" class="btn btn-raised btn-dark btn-sm">
        <i class="fas fa-arrow-left"></i> &nbsp; Regresar
    </a>

      <form action="/total/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">
      <form action="/total/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="on">
        <fieldset>
          <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información del paciente</legend>

          <div class="container-fluid">
            <div class="row g-4"> 

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="hta_estadio_1" class="bmd-label-floating">HTA Estadio I</label>
                  <input type="number" class="form-control" name="hta_estadio_1" id="hta_estadio_1" value="<?= htmlspecialchars($data['hta_estadio_1']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="hta_estadio_2" class="bmd-label-floating">HTA Estadio II</label>
                  <input type="number" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="form-control" name="hta_estadio_2" id="hta_estadio_2" maxlength="35" value="<?= htmlspecialchars($data['hta_estadio_2']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="chagas" class="bmd-label-floating">Chagas </label>
                  <input type="number" class="form-control" name="chagas" id="chagas" value="<?= htmlspecialchars($data['chagas']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="hta_diabetes_tipo_1" class="bmd-label-floating">HTA + Diabetes Tipo I</label>
                  <input type="number" class="form-control" name="hta_diabetes_tipo_1" id="hta_diabetes_tipo_1" value="<?= htmlspecialchars($data['hta_diabetes_tipo_1']) ?>" >
                </div>
              </div>

               <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="hta_diabetes_tipo_2" class="bmd-label-floating">HTA + Diabetes Tipo II</label>
                  <input type="number" class="form-control" name="hta_diabetes_tipo_2" id="hta_diabetes_tipo_2" value="<?= htmlspecialchars($data['hta_diabetes_tipo_2']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="fallecidos" class="bmd-label-floating">Fallecidos</label>
                  <input type="number" class="form-control" name="fallecidos" id="fallecidos" value="<?= htmlspecialchars($data['fallecidos']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="pesquisados" class="bmd-label-floating">Pesquisados</label>
                  <input type="number" class="form-control" name="pesquisados" id="pesquisados" value="<?= htmlspecialchars($data['pesquisados']) ?>" >
                </div>
              </div>

              <div class="col-12 col-md-6">
    <div class="form-group">
        <label for="fecha">Fecha de Registro</label>
        <input type="date" name="fecha" id="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
    </div>
</div>



              
            </div>
          </div>
        </fieldset>

       
        <div class="text-center mt-5">
          
          
          &nbsp;&nbsp;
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
