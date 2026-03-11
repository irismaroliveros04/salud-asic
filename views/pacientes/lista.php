<main class="full-box main-container">
    <!-- Page content -->
     <section class="full-box page-content">
        <?= $this->fetch('./header.php' , [
            'titulo' => $title, 
            'icono' => 'fas fa-user-md'
        ]); ?>
  
 
            
           <div class="container-fluid barra-acciones">
    <div class="row">
        <div class="col-12">
            
            <div class="btn-group-capsule">

                <a href="/pacientes/nuevo" class="btn-capsule btn-blue">
                    <i class="fas fa-plus-circle"></i>
                    <span>Agregar</span>
                </a>

                <a href="/pacientes/reporte" class="btn-capsule btn-purple">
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
          <th>Fecha de Nacimiento</th>
          <th>Edad</th>
          <th>Sexo</th>
          <th>Peso</th>
          <th>Talla</th>
          <th>Dirección</th>
          <th>Editar</th>
        </tr>
      </thead>

      <tbody>
        <?php foreach ($lista as $paciente): ?>
        <tr>
          <td><?= htmlspecialchars($paciente['cedula']) ?></td>
          <td><?= strtolower($paciente['nombre']) ?></td>
          <td><?= strtolower($paciente['apellido']) ?></td>
          <td><?= $paciente['fecha_nacimiento'] ?></td>
<td><?= $paciente['edad'] ?></td>
          <td><?= strtolower($paciente['sexo']) ?></td>
          <td><?= $paciente['peso'] ?></td>
          <td><?= $paciente['talla'] ?></td>
          <td><?= strtolower($paciente['direccion']) ?></td>
          <td>
            <a href="/pacientes/editar/<?= $paciente['id'] ?>" class="btn btn-success btn-sm" title="Editar">
              <i class="far fa-edit"></i>
            </a>
          </td>
          
        </tr>
        <?php endforeach; ?>
      </tbody>

      <tfoot>
        <tr>
          <th>Cédula</th>
          <th>Nombre</th>
          <th>Apellido</th>
          <th>Fecha de Nacimiento</th>
          <th>Edad</th>
          <th>Sexo</th>
          <th>Peso</th>
          <th>Talla</th>
          <th>Dirección</th>
          <th>Editar</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

     <script>
        (function($) {
            new DataTable("#lista", {
                language: datatables_espanol,

                order: [
                    [0, "desc"]
                ],
            })
        })(jQuery);


    </script>



    
</main>