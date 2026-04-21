<?php
session_start();
include("conexion.php");

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

$equipos = $conn->query("SELECT * FROM equipos");
$estudiantes = $conn->query("SELECT * FROM usuarios WHERE rol='estudiante'");
?>

<h2>Asignar Estudiante a Equipo</h2>

<form action="guardar_equipo_estudiante.php" method="POST">

    <label>Equipo:</label><br>
    <select name="equipo">
        <?php while($e = $equipos->fetch_assoc()) { ?>
            <option value="<?php echo $e['id']; ?>">
                <?php echo $e['nombre']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Estudiante:</label><br>
    <select name="estudiante">
        <?php while($u = $estudiantes->fetch_assoc()) { ?>
            <option value="<?php echo $u['id']; ?>">
                <?php echo $u['nombre']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit">Asignar</button>

</form>