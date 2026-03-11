 <main class="full-box main-container">
   <!-- Page content -->
   <section class="full-box page-content">
     <?= $this->fetch('./header.php', [
        'titulo' => $title,
        'icono' => 'fas fa-syringe'
      ]); ?>


     <!-- Main content -->

     <?php include __DIR__ . '/../cardiovascular/partials/tabs.php'; ?>


     <div class="container mt-4 mb-5">
       <div class="card shadow-lg border-0 rounded-3">
         <div class="card-body p-4">

           <form action="/cronicas/nuevo" method="POST" class="form-neon" autocomplete="off" enctype="multipart/form-data">
             <fieldset>
               <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información</legend>

               <div class="container-fluid">
                 <div class="row g-4">



                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="cardiopatia_isquemica_cronica" class="bmd-label-floating">Cardiopatia Isquémica Cronica</label>
                       <input type="number" class="form-control" name="cardiopatia_isquemica_cronica" id="cardiopatia_isquemica_cronica" maxlength="35">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="nefropatia_hipertensiva" class="bmd-label-floating">Nefropatia Hipertensiva</label>
                       <input type="number" pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{1,35}" class="form-control" name="nefropatia_hipertensiva" id="nefropatia_hipertensiva" maxlength="35">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="arritmias" class="bmd-label-floating">Arritmias </label>
                       <input type="number" class="form-control" name="arritmias" id="arritmias">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="valvulopatia" class="bmd-label-floating">Valvulopatia</label>
                       <input type="number" class="form-control" name="valvulopatia" id="valvulopatia">
                     </div>
                   </div>

                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="miocardiopatia_dilatada" class="bmd-label-floating">Miocardiopatía Dilatada</label>
                       <input type="number" class="form-control" name="miocardiopatia_dilatada" id="miocardiopatia_dilatada">
                     </div>
                   </div>
                   <div class="col-12 col-md-6">
                     <div class="form-group">
                       <label for="fecha" class="bmd-label-floating">Fecha de Registro</label>
                       <input type="date" name="fecha" id="fecha" class="form-control" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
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