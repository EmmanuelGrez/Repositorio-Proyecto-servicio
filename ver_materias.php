<?php
session_start();
include("conexion.php");

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

$sql = "SELECT materias.nombre AS materia, usuarios.nombre AS docente
        FROM materias
        LEFT JOIN usuarios ON materias.id_docente = usuarios.id";

$result = $conn->query($sql);
?>

<h2>Materias con Docente</h2>

<a href="admin.php">Volver</a><br><br>

<table border="1">
<tr>
    <th>Materia</th>
    <th>Docente</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['materia']}</td>
        <td>" . ($row['docente'] ?? "Sin asignar") . "</td>
    </tr>";
}
?>
</table>