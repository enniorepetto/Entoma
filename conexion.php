<?php
$servername = "localhost";  
$username = "root";  
$password = "";
$database = "entoma"; 


$conexion = new mysqli($servername, $username, $password, $database);


if ($conexion->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
