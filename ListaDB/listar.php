<?php
$host = "127.0.0.1";
$usuario = "root";
$contraseña = "";
$base_datos = "ListaDB";
$puerto = 3306;

$conn = new mysqli($host, $usuario, $contraseña, $base_datos, $puerto);

if ($conn->connect_errno) {
    echo "Error de conexión: " . $conn->connect_error;
    exit;
}

$resultado = $conn->query("SELECT * FROM registros ORDER BY id DESC");

if ($resultado->num_rows === 0) {
    echo "<p>No hay registros.</p>";
} else {
    echo '<table border="1" style="width:100%; margin-top:20px; border-collapse: collapse;">';
    echo '<thead style="background:#007bff; color:#fff;"><tr><th>ID</th><th>Apellidos</th><th>Nombres</th><th>Matrícula</th><th>Correo</th></tr></thead><tbody>';
    while ($fila = $resultado->fetch_assoc()) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($fila['id']) . '</td>';
        echo '<td>' . htmlspecialchars($fila['apellidos']) . '</td>';
        echo '<td>' . htmlspecialchars($fila['nombres']) . '</td>';
        echo '<td>' . htmlspecialchars($fila['matricula']) . '</td>';
        echo '<td>' . htmlspecialchars($fila['correo']) . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
}

$conn->close();
?>
