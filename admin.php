<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}
?>

<h1>Panel de Administrador</h1>

<p>Bienvenido: <?php echo $_SESSION['usuario']; ?></p>

<a href="crear_usuario.html">Crear usuario</a><br>
<a href="ver_usuarios.php">Ver usuarios</a><br>
<a href="logout.php">Cerrar sesión</a>