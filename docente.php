<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "docente") {
    header("Location: login.html");
    exit();
}
?>

<h1>Panel Docente</h1>
<p>Bienvenido: <?php echo $_SESSION['usuario']; ?></p>
<a href="logout.php">Cerrar sesión</a>