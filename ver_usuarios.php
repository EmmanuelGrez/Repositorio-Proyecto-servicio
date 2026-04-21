<?php
session_start();
include("conexion.php");

// Solo administrador puede ver esta página
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

$sql = "SELECT * FROM usuarios";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Usuarios</title>
</head>
<body>

<h2>Lista de Usuarios</h2>

<a href="admin.php">Volver al panel</a><br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Rol</th>
        <th>Acciones</th>
    </tr>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['correo']}</td>
                <td>{$row['rol']}</td>
                <td>";

            // Botón editar siempre disponible
            echo "<a href='editar_usuario.php?id={$row['id']}'>Editar</a> | ";

            // Si NO es administrador → puede eliminar
            if ($row['rol'] != "administrador") {
                echo "<a href='eliminar_usuario.php?id={$row['id']}'
                onclick=\"return confirm('¿Seguro que quieres eliminar este usuario?');\">
                Eliminar</a>";
            } else {
                echo "Protegido";
            }

            echo "</td></tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No hay usuarios registrados</td></tr>";
    }
    ?>

</table>

</body>
</html>