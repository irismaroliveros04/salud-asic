 <main class="full-box main-container">
   <!-- Page content -->
   <section class="full-box page-content">
     <?= $this->fetch('./header.php', [
        'titulo' => $title,
        'icono' => 'fas fa-heartbeat'
      ]); ?>


     <!-- Main content -->

     <?php include __DIR__ . '/../cardiovascular/partials/tabs.php'; ?>


     <div class="container mt-4 mb-5">
       <div class="card shadow-lg border-0 rounded-3">
         <div class="card-body p-4">

           <form action="/complicaciones/nuevo" method="POST" class="form-neon" autocomplete="off" enctype="multipart/form-data">
             <fieldset>
               <legend class="mb-4"><i class="far fa-address-card"></i> &nbsp; Información</legend>

               <div class="container-fluid">
                 <div class="row g-4">



                   <div class="container-fluid">
                     <div class="row g-4">

                       <!-- Infarto de Miocardio -->
                       <div class="col-12 col-md-6">
                         <div class="form-group">
                           <label for="infarto_miocardio" class="bmd-label-floating">Infarto del Miocardio</label>
                           <input type="number" class="form-control" name="infarto_miocardio" id="infarto_miocardio" maxlength="35">
                         </div>
                       </div>

                       <!-- Angina Inestable -->
                       <div class="col-12 col-md-6">
                         <div class="form-group">
                           <label for="angina_inestable" class="bmd-label-floating">Angina Inestable</label>
                           <input type="number" class="form-control" name="angina_inestable" id="angina_inestable" maxlength="35">
                         </div>
                       </div>

                       <!-- Angina Estable -->
                       <div class="col-12 col-md-6">
                         <div class="form-group">
                           <label for="angina_estable" class="bmd-label-floating">Angina Estable</label>
                           <input type="number" class="form-control" name="angina_estable" id="angina_estable">
                         </div>
                       </div>

                       <!-- Angina Prinzmetal -->
                       <div class="col-12 col-md-6">
                         <div class="form-group">
                           <label for="angina_prinzmetal" class="bmd-label-floating">Angina Prinzmetal</label>
                           <input type="number" class="form-control" name="angina_prinzmetal" id="angina_prinzmetal">
                         </div>
                       </div>

                       <!-- Crisis Hipertensiva -->
                       <div class="col-12 col-md-6">
                         <div class="form-group">
                           <label for="crisis_hipertensiva" class="bmd-label-floating">Crisis Hipertensiva</label>
                           <input type="number" class="form-control" name="crisis_hipertensiva" id="crisis_hipertensiva">
                         </div>
                       </div>

                       <!-- Insuficiencia Cardiaca HTA -->
                       <div class="col-12 col-md-6">
                         <div class="form-group">
                           <label for="insuficiencia_cardiaca_hta" class="bmd-label-floating">Insuficiencia Cardiaca HTA</label>
                           <input type="number" class="form-control" name="insuficiencia_cardiaca_hta" id="insuficiencia_cardiaca_hta">
                         </div>
                       </div>

                       <!-- Edema Agudo Pulmonar -->
                       <div class="col-12 col-md-6">
                         <div class="form-group">
                           <label for="edema_agudo_pulmonar" class="bmd-label-floating">Edema Agudo Pulmonar</label>
                           <input type="number" class="form-control" name="edema_agudo_pulmonar" id="edema_agudo_pulmonar">
                         </div>
                       </div>

                       <!-- Accidente Cerebro Vascular -->
                       <div class="col-12 col-md-6">
                         <div class="form-group">
                           <label for="accidente_cerebro_vascular" class="bmd-label-floating">Accidente Cerebro Vascular</label>
                           <input type="number" class="form-control" name="accidente_cerebro_vascular" id="accidente_cerebro_vascular">
                         </div>
                       </div>

                       <!-- Fecha de Registro -->
                       <div class="col-12 col-md-6">
                         <div class="form-group">
                           <label for="fecha" class="bmd-label-floating">Fecha de Registro</label>
                           <input type="date" name="fecha" id="fecha" class="form-control" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
                         </div>
                       </div>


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