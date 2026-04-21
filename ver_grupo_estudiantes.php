<?php
session_start();
include("conexion.php");

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

$sql = "SELECT grupos.nombre AS grupo, usuarios.nombre AS estudiante
        FROM grupo_estudiante
        JOIN grupos ON grupo_estudiante.id_grupo = grupos.id
        JOIN usuarios ON grupo_estudiante.id_estudiante = usuarios.id";

$result = $conn->query($sql);
?>

<h2>Estudiantes por Grupo</h2>

<table border="1">
<tr>
    <th>Grupo</th>
    <th>Estudiante</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['grupo']}</td>
        <td>{$row['estudiante']}</td>
    </tr>";
}
?>
</table>