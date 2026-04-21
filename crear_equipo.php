<?php
session_start();
include("conexion.php");

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

// Obtener grupos
$grupos = $conn->query("SELECT * FROM grupos");
?>

<h2>Crear Equipo</h2>

<form action="guardar_equipo.php" method="POST">

    <label>Nombre del equipo:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Grupo:</label><br>
    <select name="grupo">
        <?php while($g = $grupos->fetch_assoc()) { ?>
            <option value="<?php echo $g['id']; ?>">
                <?php echo $g['nombre']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit">Guardar</button>

</form>