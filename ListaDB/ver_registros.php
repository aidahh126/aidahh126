<?php
$conexion = new mysqli("localhost", "root", "", "ListaDB", 3306);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

$resultado = $conexion->query("SELECT * FROM registros ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Registros</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h1>Lista de registros</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Apellidos</th>
            <th>Nombres</th>
            <th>Matrícula</th>
            <th>Correo</th>
        </tr>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($fila['id']) ?></td>
                <td><?= htmlspecialchars($fila['apellidos']) ?></td>
                <td><?= htmlspecialchars($fila['nombres']) ?></td>
                <td><?= htmlspecialchars($fila['matricula']) ?></td>
                <td><?= htmlspecialchars($fila['correo']) ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
    <br>
    <a href="index.html">Volver</a>
</body>
</html>
<?php
$conexion->close();
?>
