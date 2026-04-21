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
?>

<h2>Crear Grupo</h2>

<form action="guardar_grupo.php" method="POST">

    <label>Nombre del grupo:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Materia:</label><br>
    <select name="materia">
        <?php while($m = $materias->fetch_assoc()) { ?>
            <option value="<?php echo $m['id']; ?>">
                <?php echo $m['nombre']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit">Guardar</button>

</form>