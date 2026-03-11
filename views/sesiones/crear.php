 <main class="full-box main-container">
    <!-- Page content -->
     <section class="full-box page-content">
        <?= $this->fetch('./header.php' , [
            'titulo' => $title, 
            'icono' => 'fas fa-book-reader'
        ]); ?>

        

     <div class="container-fluid barra-acciones mb-3">
    <div class="row">
        <div class="col-12 d-flex justify-content-end">

            <div class="btn-group-capsule">

                <a href="/sesiones" class="btn-capsule btn-blue">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Lista</span>
                </a>

            </div>

        </div>
    </div>
</div>
  

    <!-- Main content -->

  

<div class="container mt-4 mb-5">
  <div class="card shadow-lg border-0 rounded-3">
    <div class="card-body p-4">

      <form action="/sesiones/nuevo" method="POST" class="form-neon" autocomplete="off" enctype="multipart/form-data">
        <fieldset>
          <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información</legend>

          <div class="container-fluid">
            <div class="row g-4"> <!-- g-4 agrega espacio entre columnas -->

              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="programa_salud" class="bmd-label-floating">Programa de Salud *</label>
                  <select class="form-control" name="programa_salud" id="programa_salud" required>
                    <option value="" disabled selected>Seleccione una opción</option>
                    <option value="cardiovascular">Cardiovascular</option>
                    <option value="renal">Renal</option>
                    <option value="salud respiratoria">Salud Respiratoria</option>
                  </select>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="descripcion_actividad" class="bmd-label-floating">Descripción de Actividad *</label>
 <input 
      type="text"
      class="form-control"
      name="descripcion_actividad"
      id="descripcion_actividad"
      maxlength="100"
      required
    >                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="tema" class="bmd-label-floating">Tema *</label> 
                  <input type="text" class="form-control" name="tema" id="tema" maxlength="100" required>

                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="fecha_actividad" class="bmd-label-floating">Fecha de la Actividad *</label>
                  <input type="date" class="form-control" name="fecha_actividad" id="fecha_actividad" required>
                </div>
              </div>

              

              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="lugar" class="bmd-label-floating">Lugar *</label>
                  <input type="text" class="form-control" name="lugar" id="lugar" maxlength="50" required>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="num_participante" class="bmd-label-floating">Número de Participantes *</label>
                  <input type="number" class="form-control" name="num_participante" id="num_participante" min="1" required>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="responsables" class="bmd-label-floating">Responsables *</label>
<textarea class="form-control" name="responsables" id="responsables" maxlength="200" rows="2" required></textarea>
                </div>
              </div>

              

              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="individual_colectivamente" class="bmd-label-floating">¿Individual o colectivamente? *</label>
                  <select class="form-control" name="individual_colectivamente" id="individual_colectivamente" required>
                    <option value="" disabled selected>Seleccione una opción</option>
                    <option value="individual">Individual</option>
                    <option value="colectivamente">Colectivamente</option>
                  </select>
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