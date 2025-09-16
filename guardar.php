<?php
include("conexion.php");

$usuario = $_POST['usuario'];


$carpeta = "uploads/";

if (!is_dir($carpeta)) {
    mkdir($carpeta, 0777, true);
}

$nombreFoto = basename($_FILES["foto"]["name"]);
$rutaFoto = $carpeta . $nombreFoto;

if (move_uploaded_file($_FILES["foto"]["tmp_name"], $rutaFoto)) {
    $sql = "INSERT INTO publicaciones (foto, usuario) VALUES ('$rutaFoto', '$usuario')";
    if ($conexion->query($sql) === TRUE) {
        echo " Publicación guardada correctamente <br>";
        echo "<a href='ver.php'>Ver publicaciones</a>";
    } else {
        echo " Error: " . $sql . "<br>" . $conexion->error;
    }
} else {
    echo " Error al subir la foto.";
}

$conn->close();
?>
