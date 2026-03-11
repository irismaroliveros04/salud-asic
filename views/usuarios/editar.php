<main class="full-box main-container">
    <!-- Page content -->
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-users'
        ]) ?>
 
       <!-- Main content -->
<div class="container mt-4 mb-5">
  <div class="card shadow-lg border-0 rounded-3">
    <div class="card-body p-4">

    <a href="/usuarios" class="btn btn-raised btn-dark btn-sm">
        <i class="fas fa-arrow-left"></i> &nbsp; Regresar
    </a>

      <form action="/usuarios/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off" id="formUserEditar" novalidate>
        <!-- Información personal -->
        <fieldset>
          <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información personal</legend>
          <div class="container-fluid">
            <div class="row g-4">

              <!-- Cédula -->
              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="cedula" class="bmd-label-floating">Cédula *</label>
                  <input type="text"  class="form-control" name="cedula" id="cedula" maxlength="8" value="<?= htmlspecialchars($data['cedula']) ?>" >
                </div>
              </div>

              <!-- Nombre -->
              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="usuario_nombre" class="bmd-label-floating">Nombre *</label>
                  <input type="text"  class="form-control" name="usuario_nombre" id="usuario_nombre" maxlength="30" value="<?= htmlspecialchars($data['nombre']) ?>" >
                </div>
              </div>

              <!-- Apellido -->
              <div class="col-12 col-md-4">
                <div class="form-group">
                  <label for="usuario_apellido" class="bmd-label-floating">Apellido *</label>
                  <input type="text"  class="form-control" name="usuario_apellido" id="usuario_apellido" maxlength="30" value="<?= htmlspecialchars($data['apellido']) ?>" >
                </div>
              </div>

              <!-- Teléfono -->
              <div class="col-12 col-md-6">
                <div class="form-group">
                  <label for="usuario_telefono" class="bmd-label-floating">Teléfono</label>
                  <input type="text"  class="form-control" name="usuario_telefono" id="usuario_telefono" maxlength="11" value="<?= htmlspecialchars($data['telefono']) ?>">
                </div>
              </div>

            </div>
          </div>
        </fieldset>

        <br><br>

        <!-- Información de la cuenta -->
        <fieldset>
          <legend class="mb-4"><i class="fas fa-user-lock"></i> &nbsp; Información de la cuenta</legend>
          <div class="container-fluid">
            <div class="row g-4">

              <!-- Correo -->
              <div class="col-12 col-md-12">
                <div class="form-group">
                  <label for="correo" class="bmd-label-floating">Correo *</label>
                  <input type="email" class="form-control" name="correo" id="correo" maxlength="40" value="<?= htmlspecialchars($data['correo']) ?>" required>
                </div>
              </div>

            </div>
          </div>
        </fieldset>

        <br><br>

        <!-- Nivel de privilegio -->
        <fieldset>
          <legend class="mb-4"><i class="fas fa-medal"></i> &nbsp; Nivel de privilegio</legend>
          <div class="container-fluid">
            <div class="row g-4">
              <div class="col-12">
                <p><span class="badge badge-info">Coordinador(a)</span></p>
                <p><span class="badge badge-success">Jefe(a) de Programas</span></p>
                <p><span class="badge badge-dark">Doctor(a) en Jefe</span></p>
                <div class="form-group">
                  <select class="form-control" name="usuario_privilegio" id="usuario_privilegio">
                    <option value="" disabled>Seleccione una opción</option>
                    <?php foreach ($roles as $valor => $nombre): ?>
                      <option <?= $valor == $data['rol'] ? 'selected' : '' ?> value="<?= htmlspecialchars($valor) ?>"><?= htmlspecialchars($nombre) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
            </div>
          </div>
        </fieldset>

        <!-- Botones -->
         
    </a>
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

    <script src="<?= assets('js/validation/editarUser.js') ?>"></script>   

</main>
