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

// Obtener estudiantes
$estudiantes = $conn->query("SELECT * FROM usuarios WHERE rol='estudiante'");
?>

<h2>Asignar Estudiante a Grupo</h2>

<form action="guardar_estudiante_grupo.php" method="POST">

    <label>Grupo:</label><br>
    <select name="grupo">
        <?php while($g = $grupos->fetch_assoc()) { ?>
            <option value="<?php echo $g['id']; ?>">
                <?php echo $g['nombre']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Estudiante:</label><br>
    <select name="estudiante">
        <?php while($e = $estudiantes->fetch_assoc()) { ?>
            <option value="<?php echo $e['id']; ?>">
                <?php echo $e['nombre']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit">Asignar</button>

</form>