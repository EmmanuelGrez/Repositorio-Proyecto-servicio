<?php
session_start();
include("conexion.php");

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

$sql = "SELECT equipos.nombre AS equipo, grupos.nombre AS grupo
        FROM equipos
        JOIN grupos ON equipos.id_grupo = grupos.id";

$result = $conn->query($sql);
?>

<h2>Lista de Equipos</h2>

<table border="1">
<tr>
    <th>Equipo</th>
    <th>Grupo</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['equipo']}</td>
        <td>{$row['grupo']}</td>
    </tr>";
}
?>
</table>