<main class="full-box main-container">
    <!-- Page content -->
    <section class="full-box page-content">
        <?= $this->fetch('./header.php', [
            'titulo' => $title,
            'icono' => 'fas fa-users'
        ]); ?>

         <div class="container-fluid barra-acciones mb-3">
    <div class="row">
        <div class="col-12 d-flex justify-content-end">

            <div class="btn-group-capsule">

                <a href="/usuarios" class="btn-capsule btn-blue">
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

                    <form action="/usuarios/nuevo" method="POST" class="form-neon" autocomplete="off" id="formUsuario"   novalidate>
                        <!-- Información personal -->
                        <fieldset>
                            <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información personal</legend>
                            <div class="container-fluid">
                                <div class="row g-4">

                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="cedula" class="bmd-label-floating">Cédula *</label>
                                            <input type="text"  class="form-control" name="cedula" id="cedula" value="<?= $old['cedula'] ?? '' ?>" maxlength="8" >
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="usuario_nombre" class="bmd-label-floating">Nombre *</label>
                                            <input type="text"  class="form-control" name="usuario_nombre" id="usuario_nombre" value="<?= $old['usuario_nombre'] ?? '' ?>" maxlength="30">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <div class="form-group">
                                            <label for="usuario_apellido" class="bmd-label-floating">Apellido *</label>
                                            <input type="text"  class="form-control" name="usuario_apellido" id="usuario_apellido"  value="<?= $old['usuario_apellido'] ?? '' ?>" maxlength="30">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="usuario_telefono" class="bmd-label-floating">Teléfono</label>
<input type="text" class="form-control" name="usuario_telefono" id="usuario_telefono"  value="<?= $old['usuario_telefono'] ?? '' ?>" maxlength="11">                                        </div>
                                    </div>

                                </div>
                            </div>
                        </fieldset>

                        <!-- Información de la cuenta -->
                        <fieldset>
                            <legend class="mb-4"><i class="fas fa-user-lock"></i> &nbsp; Información de la cuenta</legend>
                            <div class="container-fluid">
                                <div class="row g-4">

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="correo" class="bmd-label-floating">Correo *</label>
                                            <input type="email" class="form-control" name="correo" id="correo"   value="<?= $old['correo'] ?? '' ?>" maxlength="40">
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="usuario_clave_1" class="bmd-label-floating">Contraseña *</label>
                                            <input type="password" class="form-control" name="usuario_clave_1" id="usuario_clave_1"  >
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <div class="form-group">
                                            <label for="usuario_clave_2" class="bmd-label-floating">Repetir contraseña *</label>
                                            <input type="password" class="form-control" name="usuario_clave_2" id="usuario_clave_2" >
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </fieldset>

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
                                            <select class="form-control" name="usuario_privilegio"   id="usuario_privilegio" required>
                                                <option value="" selected disabled>Seleccione una opción</option>
                                                <?php foreach ($roles as $valor => $nombre): ?>
                                                    <option value="<?= $valor ?>" <?= (isset($old['usuario_privilegio']) && $old['usuario_privilegio'] == $valor) ? 'selected' : '' ?>>
                                                        <?= $nombre ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                        <div class="text-center mt-5">
                            
                            
                            &nbsp;&nbsp;
                            <button type="submit" class="btn btn-raised btn-info btn-sm">
                                <i class="far fa-save"></i> &nbsp; Guardar
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </section>

<script src="<?= assets('js/validation/usuarios.js') ?>"></script>   

    <?php if (!empty($error)): ?>
    <script>
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "<?= $error ?>"
        });
    </script>
    <?php endif; ?>
</main>
