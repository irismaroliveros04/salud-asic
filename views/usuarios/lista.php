<main class="full-box main-container">
    <!-- Page content -->
     <section class="full-box page-content">
        <?= $this->fetch('./header.php' , [
            'titulo' => $title, 
            'icono' => 'fas fa-users'
        ]); ?>
 <div class="container-fluid barra-acciones">
    <div class="row">
        <div class="col-12">
            
            <div class="btn-group-capsule">

                <a href="/usuarios/nuevo" class="btn-capsule btn-blue">
                    <i class="fas fa-plus-circle"></i>
                    <span>Agregar</span>
                </a>

                <a href="/usuarios/reportes" class="btn-capsule btn-purple">
                    <i class="fas fa-file"></i>
                    <span>Generar Reportes</span>
                </a>

            </div>

        </div>
    </div>
</div>

   <!-- Main content -->
<div class="container-fluid">
  <div class="table-responsive">
    <table id="lista" class="table table-bordered table-striped text-center">
      <thead class="thead-dark">
        <tr>
          <th>Cédula</th>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Teléfono</th>
          <th>Correo</th>
          <th>Estado</th>
          <th>Rol</th>
          <th>Editar</th>
          <th>Cambiar Estado</th>
        </tr>
      </thead>

      <tbody>
        <?php foreach ($lista as $usuario): ?>
        <tr>
          <td><?= htmlspecialchars($usuario['cedula']) ?></td>
          <td><?= strtolower($usuario['nombre']) ?></td>
          <td><?= strtolower($usuario['apellido']) ?></td>
          <td><?= htmlspecialchars($usuario['telefono']) ?></td>
          <td><?= strtolower($usuario['correo']) ?></td>
          <td><?= strtolower($usuario['estado']) ?></td>
          <td><?= nombreRol($usuario['rol']) ?></td>
          <td>
            <?php if ($usuario['id'] != $_SESSION['usuario_id']): ?>
              <a href="/usuarios/editar/<?= $usuario['id'] ?>" class="btn btn-success btn-sm" title="Editar">
                <i class="far fa-edit"></i>
              </a>
            <?php else: ?>
              <button disabled class="btn btn-secondary btn-sm" title="No puedes editar tu propio usuario">
                <i class="far fa-edit"></i>
              </button>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($usuario['id'] != $_SESSION['usuario_id']): ?>
              <?php if ($usuario['estado'] === 'activo'): ?>
                <button class="btn btn-warning btn-sm btn-deactivate-user" data-id="<?= $usuario['id'] ?>" title="Desactivar usuario">
                  <i class="fas fa-user-slash"></i>
                </button>
              <?php else: ?>
                <button class="btn btn-success btn-sm btn-activate-user" data-id="<?= $usuario['id'] ?>" title="Activar usuario">
                  <i class="fas fa-user-check"></i>
                </button>
              <?php endif; ?>
            <?php else: ?>
              <button disabled class="btn btn-secondary btn-sm" title="No puedes cambiar tu propio estado">
                <i class="fas fa-ban"></i>
              </button>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>

      <tfoot>
        <tr>
          <th>Cédula</th>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Teléfono</th>
          <th>Correo</th>
          <th>Estado</th>
          <th>Rol</th>
          <th>Editar</th>
          <th>Cambiar Estado</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>
</section>

     <script>
        (function($) {
            new DataTable("#lista", {
                language: datatables_espanol
            })
        })(jQuery);


         // OnClick para botones de activar usuarios
            $(".btn-activate-user").on("click", function(e) {
                e.preventDefault();

                const userId = $(this).data('id');
                const activationUrl = `/usuarios/activar/${userId}`;
                Swal.fire({
                    title: "¿Estás seguro que quieres activar a este usuario?",
                    type: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "¡Si, activar!",
                    cancelButtonText: "No, cancelar",
                }).then((result) => {
                    if (result.value) {
                        window.location = activationUrl;
                    }
                });
            });

            // OnClick para botones de desactivar usuarios
            $(".btn-deactivate-user").on("click", function(e) {
                e.preventDefault();

                const userId = $(this).data('id');
                const deactivationUrl = `/usuarios/desactivar/${userId}`;
                Swal.fire({
                    title: "¿Estás seguro que quieres desactivar a este usuario?",
                    type: "question",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "¡Si, desactivar!",
                    cancelButtonText: "No, cancelar",
                }).then((result) => {
                    if (result.value) {
                        window.location = deactivationUrl;
                    }
                });
            });
    </script>

    
</main>