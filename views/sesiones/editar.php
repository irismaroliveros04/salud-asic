  <main class="full-box main-container">
    <!-- Page content -->
     <section class="full-box page-content">
        <?= $this->fetch('./header.php' , [
            'titulo' => $title, 
            'icono' => 'fas fa-book-reader'
        ]); ?>


    <!-- Main content -->
 <!-- Main content -->

 
<div class="container mt-4 mb-5">
  <div class="card shadow-lg border-0 rounded-3">
    <div class="card-body p-4">
      <a href="/sesiones" class="btn btn-raised btn-dark btn-sm">
        <i class="fas fa-arrow-left"></i> &nbsp; Regresar
    </a>
    

      <form action="/sesiones/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off" enctype="multipart/form-data">
        <fieldset>
          <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información</legend>

          <div class="container-fluid">
            <div class="row g-4">

              <!-- Programa de Salud -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="programa_salud" class="bmd-label-floating">Programa de Salud *</label>
                  <select class="form-control" name="programa_salud" id="programa_salud" required>
                    <option value="" disabled>Seleccione una opción</option>
                    <option <?= $data['programa_salud'] == 'cardiovascular' ? 'selected' : '' ?> value="cardiovascular">Cardiovascular</option>
                    <option <?= $data['programa_salud'] == 'renal' ? 'selected' : '' ?> value="renal">Renal</option>
                    <option <?= $data['programa_salud'] == 'salud_respiratoria' ? 'selected' : '' ?> value="salud respiratoria">Salud Respiratoria</option>
                  </select>
                </div>
              </div>

              <!-- Descripción de Actividad -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="descripcion_actividad" class="bmd-label-floating">Descripción de Actividad *</label>
                  <input type="text" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="form-control" name="descripcion_actividad"
                         id="descripcion_actividad" maxlength="35"
                         value="<?= htmlspecialchars($data['descripcion_actividad']) ?>" required>
                </div>
              </div>

              <!-- Tema -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="tema" class="bmd-label-floating">Tema *</label>
                  <input type="text" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="form-control" name="tema"
                         id="tema" maxlength="35"
                         value="<?= htmlspecialchars($data['tema']) ?>" required>
                </div>
              </div>

              <!-- Fecha -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="fecha_actividad" class="bmd-label-floating">Fecha de la Actividad *</label>
                  <input type="date" class="form-control" name="fecha_actividad" id="fecha_actividad"
                         value="<?= htmlspecialchars($data['fecha_actividad']) ?>" required>
                </div>
              </div>

              

              <!-- Lugar -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="lugar" class="bmd-label-floating">Lugar *</label>
                  <input type="text" class="form-control" name="lugar" id="lugar" maxlength="50"
                         value="<?= htmlspecialchars($data['lugar']) ?>" required>
                </div>
              </div>

              <!-- Número de Participantes -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="num_participante" class="bmd-label-floating">Número de Participantes *</label>
                  <input type="number" class="form-control" name="num_participante" id="num_participante" min="1"
                         value="<?= htmlspecialchars($data['num_participante']) ?>" required>
                </div>
              </div>

              <!-- Responsables -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="responsables" class="bmd-label-floating">Responsables *</label>
                  <input type="text" class="form-control" name="responsables" id="responsables" maxlength="50"
                         value="<?= htmlspecialchars($data['responsables']) ?>" required>
                </div>
              </div>

              

              <!-- Individual o Colectivamente -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="individual_colectivamente" class="bmd-label-floating">¿Individual o colectivamente? *</label>
                  <select class="form-control" name="individual_colectivamente" id="individual_colectivamente" required>
                    <option value="" disabled>Seleccione una opción</option>
                    <option <?= $data['individual_colectivamente'] == 'individual' ? 'selected' : '' ?> value="individual">Individual</option>
                    <option <?= $data['individual_colectivamente'] == 'colectivamente' ? 'selected' : '' ?> value="colectivamente">Colectivamente</option>
                  </select>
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
                type: 'error',
                title: 'Oops...',
                text: '<?= html($error) ?>',
                confirmButtonText: 'Aceptar'
            });
        </script>
    <?php endif; ?>

    </main> 