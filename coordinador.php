<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "coordinador") {
    header("Location: login.html");
    exit();
}
?>

<h1>Panel Coordinador</h1>
<p>Bienvenido: <?php echo $_SESSION['usuario']; ?></p>
<a href="logout.php">Cerrar sesión</a>