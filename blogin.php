<?php
session_start();
include("conexion.php");

// Recibir datos del formulario
$email = $_POST['correo'];
$pass = $_POST['contraseña'];

// Preparar consulta con la conexión
$sql = "SELECT * FROM usuarios WHERE correo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $usuario = $resultado->fetch_assoc();

    // Verificar contraseña
    if (password_verify($pass, $usuario['contrasena'])) {
        $_SESSION['usuario'] = $usuario['correo'];
        echo "✅ Bienvenido " . $usuario['correo'];
        // Si querés redirigir al index:
        // header("Location: index.html");
        // exit();
    } else {
        echo " Contraseña incorrecta";
    }
} else {
    echo " El correo no existe";
}

$stmt->close();
$conexion->close();
?>
