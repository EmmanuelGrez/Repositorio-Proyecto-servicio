<?php
session_start();
include("conexion.php");

$sql = "SELECT proyectos.nombre, proyectos.descripcion, proyectos.estado, equipos.nombre AS equipo
        FROM proyectos
        JOIN equipos ON proyectos.id_equipo = equipos.id";

$result = $conn->query($sql);
?>

<h2>Lista de Proyectos</h2>

<table border="1">
<tr>
    <th>Proyecto</th>
    <th>Descripción</th>
    <th>Estado</th>
    <th>Equipo</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['nombre']}</td>
        <td>{$row['descripcion']}</td>
        <td>{$row['estado']}</td>
        <td>{$row['equipo']}</td>
    </tr>";
}
?>
</table>