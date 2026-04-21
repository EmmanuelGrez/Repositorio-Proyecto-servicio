<?php
session_start();
include("conexion.php");

// Solo estudiante o docente
if (!isset($_SESSION['usuario'])) {
    header("Location: login.html");
    exit();
}

// Obtener proyectos
$proyectos = $conn->query("SELECT * FROM proyectos");
?>

<h2>Subir Evidencia</h2>

<form action="guardar_evidencia.php" method="POST" enctype="multipart/form-data">

    <label>Proyecto:</label><br>
    <select name="proyecto">
        <?php while($p = $proyectos->fetch_assoc()) { ?>
            <option value="<?php echo $p['id']; ?>">
                <?php echo $p['nombre']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Archivo:</label><br>
    <input type="file" name="archivo" required><br><br>

    <button type="submit">Subir</button>

</form>