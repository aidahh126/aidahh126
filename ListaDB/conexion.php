<?php
$servidor = "127.0.0.1";  // o "localhost"
$usuario = "root";         // tu usuario MySQL
$clave = "";               // tu contraseña, déjala vacía si no tienes
$baseDatos = "ListaDB";    // nombre de tu base de datos
$puerto = 3306;            // puerto MySQL que usas

$conn = new mysqli($servidor, $usuario, $clave, $baseDatos, $puerto);

if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}
?>
