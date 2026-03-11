<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <title><?= html(isset($title) ? $title . " | Salud ASIC" : 'Salud ASIC') ?></title>

    <!-- Normalize V8.0.1 -->
    <link rel="stylesheet" href="<?= assets('css/normalize.css') ?>">

        <link rel="stylesheet" href="<?= assets('css/form.css') ?>">


    <!-- Bootstrap V4.3 -->
    <link rel="stylesheet" href="<?= assets('css/bootstrap.min.css') ?>">

    <!-- Bootstrap Material Design V4.0 -->
    <link rel="stylesheet" href="<?= assets('css/bootstrap-material-design.min.css') ?>">

    <!-- Font Awesome V5.9.0 -->
    <link rel="stylesheet" href="<?= assets('css/all.css') ?>">

    <!-- Sweet Alerts V8.13.0 CSS file -->
    <link rel="stylesheet" href="<?= assets('css/sweetalert2.min.css') ?>">

    <!-- Sweet Alert V8.13.0 JS file-->
    <script src="<?= assets('js/sweetalert2.min.js') ?>"></script>

    <!-- jQuery Custom Content Scroller V3.1.5 -->
    <link rel="stylesheet" href="<?= assets('css/jquery.mCustomScrollbar.css') ?>">

    <!-- General Styles -->
    <link rel="stylesheet" href="<?= assets('css/style.css') ?>">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="<?= assets('css/datatables.min.css') ?>">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="<?= assets('css/perfil.css') ?>">


    <!-- DataTables JS -->
    <script src="<?= assets('js/datatables.min.js') ?>"></script>

    <!-- DataTables traducción al español -->
    <script src="<?= assets('js/datatables-espanol.js') ?>"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>



    <!-- Botones Flotantes -->
    <link rel="stylesheet" href="<?= assets('css/botonesFlotante.css') ?>">

        <link rel="stylesheet" href="<?= assets('css/reportes.css') ?>">


    <link rel="stylesheet" href="/assets/css/dashboard.css">

     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

     <script src="https://unpkg.com/just-validate@latest/dist/just-validate.production.min.js"></script>

     <script src="<?= assets('js/jspdf.umd.min.js') ?>"></script>
          <script src="<?= assets('js/jspdf.plugin.autotable.min.js') ?>"></script>



    <link rel="stylesheet" href="<?= assets('css/filtrado.css') ?>">



<meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">
<meta http-equiv="Expires" content="0">




</head>

<body>

   <div class="layout-app">
    <?= $this->fetch('./nav-lateral.php') ?>
    <main class="layout-content">
        <?= $content ?>
    </main>
</div>

    <!--=============================================
	=            Include JavaScript files           =
	==============================================-->
    <!-- jQuery V3.4.1 -->
    <script src="<?= assets('js/jquery-3.4.1.min.js') ?>"></script>

    <!-- popper -->
    <script src="<?= assets('js/popper.min.js') ?>"></script>

    <!-- Bootstrap V4.3 -->
    <script src="<?= assets('js/bootstrap.min.js') ?>"></script>

    <!-- jQuery Custom Content Scroller V3.1.5 -->
    <script src="<?= assets('js/jquery.mCustomScrollbar.concat.min.js') ?>"></script>

    <!-- Bootstrap Material Design V4.0 -->
    <script src="<?= assets('js/bootstrap-material-design.min.js') ?>"></script>
    <script>
        $(document).ready(function() {
            $('body').bootstrapMaterialDesign();
        });
    </script>

    <script src="<?= assets('js/main.js') ?>"></script>

    <script>
        // Fuerza la recarga si se detecta que la página viene del caché (botón atrás)
        window.onpageshow = function(event) {
            if (event.persisted || (window.performance && window.performance.navigation.type === 2)) {
                window.location.reload();
            }
        };

        // Evita que el navegador use el estado previo del historial
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php if (isset($alerta) && $alerta != ''): ?>
        <script>
            Swal.fire({
                type: "success",
                title: "Operación exitosa",
                text: "<?= html($alerta) ?>",
                confirmButtonText: "Aceptar"
            });
        </script>
    <?php endif; ?>
</body>

</html>
