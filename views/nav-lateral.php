<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


$nombre = $_SESSION['usuario_nombre'] ?? 'Usuario';
$rolBD  = $_SESSION['rol'] ?? '';
$rol = normalizarRol($rolBD);


$permisos = permisosPorRol();
$modulosPermitidos = $permisos[$rol] ?? [];
?>

<!-- Nav lateral -->
<section class="full-box nav-lateral">
    <div class="full-box nav-lateral-bg show-nav-lateral"></div>
    <div class="full-box nav-lateral-content">

        <figure class="full-box nav-lateral-avatar">
            <i class="far fa-times-circle show-nav-lateral"></i>
            <img src="/assets/avatar/logo_salud.png" class="img-fluid" alt="Avatar">
            <figcaption class="roboto-medium text-center">
                <?= html($nombre) ?> <br>
                <small class="roboto-condensed-light">
                    <?= html($rolBD) ?>
                </small>
            </figcaption>
        </figure>

        <div class="full-box nav-lateral-bar"></div>

        <nav class="full-box nav-lateral-menu">
            <ul>

                <li>
                    <a href="/dashboard">
                        <i class="fab fa-dashcube fa-fw"></i> &nbsp; Inicio
                    </a>
                </li>

                <?php if (in_array('censo', $modulosPermitidos)) : ?>
                    <li>
                        <a href="/pacientes">
                            <i class="fas fa-users"></i> &nbsp; Censo de Pacientes
                        </a>
                    </li>
                <?php endif; ?>


                <?php if (in_array('medicamentos', $modulosPermitidos)) : ?>
                    <li>
                        <a href="/medicamentos">
                            <i class="fas fa-capsules"></i> &nbsp; Entrega de Medicamentos
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array('programas', $modulosPermitidos)) : ?>
                    <li>
                        <a href="#" class="nav-btn-submenu">
                            <i class="fas fa-plus-square"></i> &nbsp; Programas de Salud
                            <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul>
                            <li>
                                <a href="/cardiovascular/nuevo">
                                    <i class="fas fa-heartbeat"></i> &nbsp; Cardiovascular
                                </a>
                            </li>
                            <li>
                                <a href="/renal/nuevo">
                                    <i class="fas fa-pills"></i> &nbsp; Renal
                                </a>
                            </li>
                            <li>
                                <a href="/salud_respiratoria/nuevo">
                                    <i class="fas fa-stethoscope"></i> &nbsp; Salud Respiratoria
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if (in_array('sesiones', $modulosPermitidos)) : ?>
                    <li>
                        <a href="/sesiones">
                            <i class="fas fa-book-reader"></i> &nbsp; Sesiones Educativas
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array('usuarios', $modulosPermitidos)) : ?>
                    <li>
                        <a href="/usuarios">
                            <i class="fas fa-user-cog"></i> &nbsp; Usuarios
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (in_array('historial', $modulosPermitidos)) : ?>
                    <li>
                        <a href="/historial">
                            <i class="fas fa-history"></i> &nbsp; Historial de acciones
                        </a>
                    </li>
                <?php endif; ?>

            </ul>
        </nav>

    </div>
</section>