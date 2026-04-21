<?php
session_start();
include("conexion.php");

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

// Obtener materias
$materias = $conn->query("SELECT * FROM materias");

// Obtener docentes
$docentes = $conn->query("SELECT * FROM usuarios WHERE rol='docente'");
?>

<h2>Asignar Docente a Materia</h2>

<form action="guardar_asignacion.php" method="POST">

    <label>Materia:</label><br>
    <select name="materia">
        <?php while($m = $materias->fetch_assoc()) { ?>
            <option value="<?php echo $m['id']; ?>">
                <?php echo $m['nombre']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Docente:</label><br>
    <select name="docente">
        <?php while($d = $docentes->fetch_assoc()) { ?>
            <option value="<?php echo $d['id']; ?>">
                <?php echo $d['nombre']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit">Asignar</button>

</form>