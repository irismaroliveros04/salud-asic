<main class="full-box main-container">
  <!-- Page content -->
  <section class="full-box page-content">
    <?= $this->fetch('./header.php', [
      'titulo' => $title,
      'icono' => 'fas fa-pills'
    ]); ?>

    <div class="container-fluid barra-acciones mb-3">
      <div class="row">
        <div class="col-12 d-flex justify-content-end">

          <div class="btn-group-capsule">

            <a href="/medicamentos" class="btn-capsule btn-blue">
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

          <form action="/medicamentos/nuevo" method="POST" class="form-neon" autocomplete="off">
            <fieldset>
              <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información </legend>

              <div class="container-fluid">
                <div class="row g-4">

                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="fecha" class="bmd-label-floating">Fecha *</label>
                      <input type="date" class="form-control" name="fecha" id="fecha" max="<?= date('Y-m-d'); ?>" value="<?= date('Y-m-d'); ?>"
                        required required>
                    </div>
                  </div>

                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="nombre" class="bmd-label-floating">Nombre *</label>
                      <input type="text" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="form-control" name="nombre" id="nombre" maxlength="30" required>
                    </div>
                  </div>

                  <div class="col-12 col-md-4">
                    <div class="form-group">
                      <label for="apellido" class="bmd-label-floating">Apellido *</label>
                      <input type="text" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="form-control" name="apellido" id="apellido" maxlength="30" required>
                    </div>
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="cedula" class="bmd-label-floating">Cédula *</label>
                      <input type="text" pattern="[0-9]{5,10}" class="form-control" name="cedula" id="cedula" maxlength="8" required>
                    </div>
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="edad" class="bmd-label-floating">Edad *</label>
                      <input type="number" class="form-control" name="edad" id="edad" min="0" max="120" required>
                    </div>
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="sexo" class="bmd-label-floating">Sexo *</label>
                      <select class="form-control" name="sexo" id="sexo" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        <option value="femenino">Femenino</option>
                        <option value="masculino">Masculino</option>
                        <option value="otro">Otro</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="hipertension_arterial" class="bmd-label-floating">¿Tiene Hipertensión Arterial? *</label>
                      <select class="form-control" name="hipertension_arterial" id="hipertension_arterial" required>
                        <option value="" disabled selected>Seleccione una opción</option>
                        <option value="si">Sí</option>
                        <option value="no">No</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="direccion" class="bmd-label-floating">Dirección *</label>
                      <input type="text" class="form-control" name="direccion" id="direccion" maxlength="50" required>
                    </div>
                  </div>

                  <div class="col-12 col-md-6">
                    <div class="form-group">
                      <label for="medicamento" class="bmd-label-floating">Medicamento *</label>
                      <input type="text" class="form-control" name="medicamento" id="medicamento" maxlength="100" required>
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
  </section>


  <script>
    window.addEventListener('DOMContentLoaded', () => {
      document.getElementById('cedula').addEventListener('blur', function() {
        const cedula = this.value.trim();
        if (!cedula) return;

        console.log('Buscando paciente con cédula:', cedula);

        fetch('/medicamentos/buscar-paciente', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json'
            },
            body: JSON.stringify({
              cedula
            }) // <- enviar JSON
          })
          .then(res => res.json())
          .then(data => {
            console.log('Paciente fetch:', data);
            if (data) {
              document.getElementById('nombre').value = data.nombre || '';
              document.getElementById('apellido').value = data.apellido || '';
              document.getElementById('edad').value = data.edad_calculada || '';
              document.getElementById('sexo').value = data.sexo || '';
              document.getElementById('direccion').value = data.direccion || '';
            } else {
              document.getElementById('nombre').value = '';
              document.getElementById('apellido').value = '';
document.getElementById('edad').value = data.edad_calculada || '';
              document.getElementById('sexo').value = '';
              document.getElementById('direccion').value = '';
            }
          })
          .catch(error => console.error('Error fetch paciente:', error));
      });
    });
  </script>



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