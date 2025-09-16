<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="login-container">
    <!-- Lado izquierdo con imagen -->
    <div class="login-left">
      <img src="fondologin1.jpg" alt="Imagen Login">
    </div>

    <!-- Lado derecho con formulario -->
    <div class="login-right">
      <h2>Iniciar Sesión</h2>
      <form>
        <input type="email" name="correo" placeholder="Correo electrónico" required>
        <input type="password" name="contraseña" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
      </form>

      <div class="extra">
        ¿No tienes cuenta? <a href="altausuario.php">Regístrate</a>
      </div>

      <div class="divider">o continúa con</div>

      <div class="social-login">
        <button class="google">Google</button>
        <button class="facebook">Facebook</button>
      </div>
    </div>
  </div>
</body>
</html>
