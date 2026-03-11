 <?php if (!empty($_SESSION['error'])): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'No se pudo actualizar',
            text: '<?= $_SESSION['error'] ?>',
            confirmButtonText: 'Aceptar'
        });
    </script>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

 
 <main class="full-box main-container">
   <!-- Page content -->
   <section class="full-box page-content">
     <?= $this->fetch('./header.php', [
        'titulo' => $title,
        'icono' => 'fas fa-user-md'
      ]) ?>
     <!-- Main content -->

     <div class="container mt-4 mb-5">

       <div class="card shadow-lg border-0 rounded-3">

         <div class="card-body p-4">
           <a href="/pacientes" class="btn btn-raised btn-dark btn-sm">
             <i class="fas fa-arrow-left"></i> &nbsp; Regresar
           </a>

           <form action="/pacientes/editar/<?= $id ?>" method="POST" class="form-neon" autocomplete="off">
             <fieldset>
               <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información del paciente</legend>

               <div class="container-fluid">
                 <div class="row g-4">

                   <div class="col-12 col-md-4">
                     <div class="form-group">
                       <label for="cedula" class="bmd-label-floating">Cedula *</label>
                       <input type="text" class="form-control" name="cedula" id="cedula" maxlength="8" value="<?= htmlspecialchars($data['cedula']) ?>">
                     </div>
                   </div>

                   <div class="col-12 col-md-4">
                     <div class="form-group">
                       <label for="nombre" class="bmd-label-floating">Nombre *</label>
                       <input type="text" class="form-control" name="nombre" id="nombre" maxlength="35" value="<?= htmlspecialchars($data['nombre']) ?>">
                     </div>
                   </div>

                   <div class="col-12 col-md-4">
                     <div class="form-group">
                       <label for="apellido" class="bmd-label-floating">Apellido *</label>
                       <input type="text" class="form-control" name="apellido" id="apellido" maxlength="35" value="<?= htmlspecialchars($data['apellido']) ?>">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="fecha_nacimiento" class="bmd-label-floating">Fecha de Nacimiento</label>
                       <input type="date" max="<?= date('Y-m-d', strtotime('-2 day')); ?>" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" maxlength="20" value="<?= htmlspecialchars($data['fecha_nacimiento']) ?>">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="edad" class="bmd-label-floating">Edad *</label>
                       <input type="number" class="form-control" name="edad" id="edad" min="0" max="120" value="<?= htmlspecialchars($data['edad']) ?>">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="sexo" class="bmd-label-floating">Sexo *</label>
                       <select class="form-control" name="sexo" id="sexo">
                         <option value="" disabled>Seleccione una opción</option>
                         <option <?= $data['sexo'] == 'femenino' ? 'selected' : '' ?> value="femenino">Femenino</option>
                         <option <?= $data['sexo'] == 'masculino' ? 'selected' : '' ?> value="masculino">Masculino</option>
                         <option <?= $data['sexo'] == 'otro' ? 'selected' : '' ?> value="otro">Otro</option>
                       </select>
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="peso" class="bmd-label-floating">Peso *</label>
                       <input type="number" class="form-control" name="peso" id="peso" maxlength="150" step="0.01" value="<?= htmlspecialchars($data['peso']) ?>">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="talla" class="bmd-label-floating">Talla *</label>
                       <input type="number" class="form-control" name="talla" id="talla" step="0.01" value="<?= htmlspecialchars($data['talla']) ?>">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="direccion" class="bmd-label-floating">Dirección *</label>
                       <input type="text" class="form-control" name="direccion" id="direccion" maxlength="150" value="<?= htmlspecialchars($data['direccion']) ?>">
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
   <script src="<?= assets('js/validation/paciente.js') ?>"></script>

 </main>