<?php
// Incluir conexión
include("conexion.php");

// Verificar que el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escapar datos para evitar inyecciones SQL
    $correo     = mysqli_real_escape_string($conexion, $_POST['correo']);
    $contrasena = mysqli_real_escape_string($conexion, $_POST['contrasena']);
    $nombre     = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $apellido   = mysqli_real_escape_string($conexion, $_POST['apellido']);
    $nacimiento = mysqli_real_escape_string($conexion, $_POST['nacimiento']);
    $calle      = mysqli_real_escape_string($conexion, $_POST['calle']);
    $numero     = mysqli_real_escape_string($conexion, $_POST['numero']);
    $borrado    = 0; // Siempre por defecto

    // Manejo de archivo de imagen
    $foto_nombre = null;
    if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $directorio = "uploads/";
        
        // Crear carpeta si no existe
        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $foto_nombre = uniqid() . "_" . basename($_FILES["foto"]["name"]);
        $ruta_archivo = $directorio . $foto_nombre;

        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $ruta_archivo)) {
            echo "Error al subir la foto.";
            exit;
        }
    }

    // Encriptar contraseña antes de guardar
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    // Consulta SQL (ajustar nombres de tabla/campos si es necesario)
    $sql = "INSERT INTO usuario 
            (correo, contraseña, nombre, apellido, nacimiento, calle, numero, seguidores, foto, borrado) 
            VALUES 
            ('$correo', '$hash', '$nombre', '$apellido', '$nacimiento', '$calle', '$numero', 0, '$foto_nombre', '$borrado')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Registro exitoso'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>
