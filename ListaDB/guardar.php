<?php
// Datos de conexión
$host = "127.0.0.1"; // o "localhost"
$usuario = "root"; // usuario MySQL
$contraseña = ""; // contraseña
$base_datos = "ListaDB"; // nombre correcto de tu BD
$puerto = 3306; // puerto de MySQL

// Crear conexión
$conn = new mysqli($host, $usuario, $contraseña, $base_datos, $puerto);

// Verificar conexión
if ($conn->connect_errno) {
    die("❌ Error de conexión MySQL: (" . $conn->connect_errno . ") " . $conn->connect_error);
}

// Recibir datos del formulario
$apellidos = $_POST['apellidos'] ?? '';
$nombres = $_POST['nombres'] ?? '';
$matricula = $_POST['matricula'] ?? '';
$correo = $_POST['correo'] ?? '';

// Validar que los campos no estén vacíos
if (empty($apellidos) || empty($nombres) || empty($matricula) || empty($correo)) {
    die("⚠️ Todos los campos son obligatorios.");
}

// Preparar consulta
$stmt = $conn->prepare("INSERT INTO registros (apellidos, nombres, matricula, correo) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $apellidos, $nombres, $matricula, $correo);

// Ejecutar e informar
if ($stmt->execute()) {
    echo "✅ Registro guardado correctamente.";
} else {
    echo "❌ Error al guardar: " . $stmt->error;
}

// Cerrar conexiones
$stmt->close();
$conn->close();
?>
