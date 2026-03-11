<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login | Programas de Salud</title>

  <link rel="stylesheet" href="<?= assets('css/estilos.css') ?>" />
</head>
<body>
  <div class="login-container">
    <div class="login-card">

      <img src="assets/img/logo_salud.png" alt="Logo" class="logo" />
      <h2>¡Bienvenidos(as)!</h2>
      <p>Por favor, ingresa tus credenciales para continuar</p>

      <form id="loginForm" action="/login" method="POST">
        <input type="text" id="correo" name="correo" placeholder="Ingrese correo" />
        <input type="password" id="clave" name="clave" placeholder="Ingrese contraseña" />
        <button type="submit">Ingresar</button>
      </form>

    </div>
  </div>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Archivo JS externo -->
  <script src="<?= assets('js/login.js') ?>"></script>

  <?php if (!empty($error)): ?>
<script>
Swal.fire({
    icon: "error",
    title: "Error de acceso",
    text: "<?= $error ?>"
});
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= assets('js/usuarioNuevo.js') ?>"></script>

<?php if (!empty($error)): ?>
<script>
Swal.fire({
    icon: "error",
    title: "Error",
    text: "<?= $error ?>"
});
</script>

<script>
    // Al cargar el login, reemplazamos el estado del historial
    // para que "atrás" no tenga a donde ir
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>
<?php endif; ?>


</body>
</html>
