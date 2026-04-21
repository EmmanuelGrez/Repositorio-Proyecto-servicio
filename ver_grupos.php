<?php
session_start();
include("conexion.php");

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

$sql = "SELECT grupos.nombre AS grupo, materias.nombre AS materia
        FROM grupos
        JOIN materias ON grupos.id_materia = materias.id";

$result = $conn->query($sql);
?>

<h2>Lista de Grupos</h2>

<a href="admin.php">Volver</a><br><br>

<table border="1">
<tr>
    <th>Grupo</th>
    <th>Materia</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['grupo']}</td>
        <td>{$row['materia']}</td>
    </tr>";
}
?>
</table>