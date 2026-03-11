<?php
// Inicia sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Variables seguras
$rol = trim($_SESSION['rol'] ?? '');
$nombre = htmlspecialchars(trim($_SESSION['usuario_nombre'] ?? 'Usuario'));
?>
	
	<!-- Main container -->
	<main class="full-box main-container">

		<!-- Page content -->
		<section class="full-box page-content">
			
		<?= $this->fetch('./header.php' , [
			'titulo' => 'Inicio', 
			'icono' => 'fab fa-dashcube fa-fw'
		])?>
			
			<!-- Content -->
			<div class="full-box tile-container">

				<a href="/pacientes" class="tile">
					<div class="tile-tittle">Total de Pacientes</div>
					<div class="tile-icon">
						<i class="fas fa-users fa-fw"></i>
						<p><?= $totalPacientes ?></p>
					</div>
				</a>

				<a href="/medicamentos" class="tile">
					<div class="tile-tittle">Total Medicamento</div>
					<div class="tile-icon">
						<i class="fas fa-capsules"></i>
						<p><?= $totalMedicamentos ?></p>
					</div>
				</a>

				

				<a href="/usuarios" class="tile">
					<div class="tile-tittle">Usuarios Activos</div>
					<div class="tile-icon">
						<i class="fas fa-user-cog"></i>
						<p><?= $totalUsuarios ?></p>
					</div>
				</a>

				<a href="/sesiones" class="tile">
					<div class="tile-tittle">Total de Sesiones </div>
					<div class="tile-icon">
						<i class="fas fa-book-reader"></i>
						<p><?= $totalSesiones ?></p>
					</div>
				</a>

				
				
			</div>
			

		</section>
	</main>
	
	
	