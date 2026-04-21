<?php
include("conexion.php");

$sql = "SELECT equipos.nombre AS equipo, usuarios.nombre AS estudiante
        FROM equipo_estudiante
        JOIN equipos ON equipo_estudiante.id_equipo = equipos.id
        JOIN usuarios ON equipo_estudiante.id_estudiante = usuarios.id";

$result = $conn->query($sql);
?>

<h2>Estudiantes por Equipo</h2>

<table border="1">
<tr>
    <th>Equipo</th>
    <th>Estudiante</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['equipo']}</td>
        <td>{$row['estudiante']}</td>
    </tr>";
}
?>
</table>