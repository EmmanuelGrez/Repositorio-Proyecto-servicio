<?php
session_start();
include("conexion.php");

// Solo admin o docente
if (!isset($_SESSION['usuario']) || 
   ($_SESSION['rol'] != "administrador" && $_SESSION['rol'] != "docente")) {
    header("Location: login.html");
    exit();
}

// Obtener equipos
$equipos = $conn->query("SELECT * FROM equipos");
?>

<h2>Crear Proyecto</h2>

<form action="guardar_proyecto.php" method="POST">

    <label>Nombre del proyecto:</label><br>
    <input type="text" name="nombre" required><br><br>

    <label>Descripción:</label><br>
    <textarea name="descripcion" required></textarea><br><br>

    <label>Estado:</label><br>
    <select name="estado">
        <option value="En proceso">En proceso</option>
        <option value="Terminado">Terminado</option>
    </select><br><br>

    <label>Equipo:</label><br>
    <select name="equipo">
        <?php while($e = $equipos->fetch_assoc()) { ?>
            <option value="<?php echo $e['id']; ?>">
                <?php echo $e['nombre']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit">Guardar</button>
