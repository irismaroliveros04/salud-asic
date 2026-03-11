 <main class="full-box main-container">
   <!-- Page content -->
   <section class="full-box page-content">
     <?= $this->fetch('./header.php', [
        'titulo' => $title,
        'icono' => 'fas fa-user-md'
      ]); ?>

     <div class="container-fluid barra-acciones mb-3">
       <div class="row">
         <div class="col-12 d-flex justify-content-end">

           <div class="btn-group-capsule">

             <a href="/pacientes" class="btn-capsule btn-blue">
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

           <form action="/pacientes/nuevo" method="POST" class="form-neon" autocomplete="off" enctype="multipart/form-data" id="paciente">
             <fieldset>
               <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información</legend>

               <div class="container-fluid">
                 <div class="row g-4">



                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="cedula" class="bmd-label-floating">Cedula *</label>
                       <input type="text" class="form-control" name="cedula" id="cedula" maxlength="8">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="nombre" class="bmd-label-floating">Nombre *</label>
                       <input type="text" class="form-control" name="nombre" id="nombre" maxlength="35">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="apellido" class="bmd-label-floating">Apellido *</label>
                       <input type="text" class="form-control" name="apellido" id="apellido" maxlength="35">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="fecha_nacimiento" class="bmd-label-floating">Fecha de Nacimiento *</label>
                       <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" maxlength="50" max="<?= date('Y-m-d', strtotime('-2 day')); ?>">
                     </div>
                   </div>



                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="sexo" class="bmd-label-floating">Sexo *</label>
                       <select class="form-control" name="sexo" id="sexo">
                         <option value="" disabled selected>Seleccione una opción</option>
                         <option value="femenino">Femenino</option>
                         <option value="masculino">Masculino</option>
                         <option value="otro">Otro</option>
                       </select>
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="peso" class="bmd-label-floating">Peso *</label>
                       <input type="number" class="form-control" name="peso" id="peso" min="1"  required>
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="talla" class="bmd-label-floating">Talla (cm) *</label>
                       <input type="number" class="form-control" name="talla" id="talla" step="0.01"  required>
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="direccion" class="bmd-label-floating">Direccion *</label>
                       <input type="text" class="form-control" name="direccion" id="direccion" maxlength="100" required>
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

     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <script src="<?= assets('js/validation/paciente.js') ?>"></script>


 </main>