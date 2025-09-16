<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro - Entoma</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="formulario.css">
</head>
<style>
  body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background: url("istockphoto-494315914-612x612.jpg") no-repeat center center fixed; /* Cambiá "fondo.jpg" por tu imagen */
    background-size: cover;
  }
</style>

<body>
  <div class="register-container">
    <h2> Únete a Entoma </h2>
    <p class="subtitle">Crea tu perfil y forma parte de nuestra comunidad de moda</p>

    <form action="baltausuario.php" method="POST" enctype="multipart/form-data" class="register-form">
      
      <!-- Columna izquierda -->
      <div class="form-group">
        <label for="correo">Correo electrónico</label>
        <input type="email" id="correo" name="correo" required>

        <label for="contrasena">Contraseña</label>
        <input type="password" id="contrasena" name="contrasena" required>

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" required>

        <label for="apellido">Apellido</label>
        <input type="text" id="apellido" name="apellido" required>

        <label for="nacimiento">Nacimiento</label>
        <input type="date" id="nacimiento" name="nacimiento" required>
      </div>

      <!-- Columna derecha -->
      <div class="form-group">
        <label for="calle">Calle</label>
        <input type="text" id="calle" name="calle" required>

        <label for="numero">Número</label>
        <input type="number" id="numero" name="numero" required>

        <label for="foto">Foto de perfil</label>
        <input type="file" id="foto" name="foto" accept="image/*">

        <input type="hidden" name="borrado" value="0">
      </div>

      <!-- Botón ocupa las dos columnas -->
      <div class="form-actions">
        <button type="submit">Registrarse</button>
      </div>
    </form>

    <p class="extra">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
  </div>
</body>
</html>
