<?php
session_start();
include("conexion.php");

// Solo administrador puede editar
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

$id = $_GET['id'];

$sql = "SELECT * FROM usuarios WHERE id=$id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar usuario</title>
</head>
<body>

<h2>Editar Usuario</h2>

<form action="actualizar_usuario.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?php echo $user['nombre']; ?>" required><br><br>

    <label>Correo:</label><br>
    <input type="email" name="correo" value="<?php echo $user['correo']; ?>" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" value="<?php echo $user['password']; ?>" required><br><br>

    <label>Rol:</label><br>

    <?php if ($user['rol'] == "administrador") { ?>

        <p><strong>Administrador (no editable)</strong></p>
        <input type="hidden" name="rol" value="administrador">

    <?php } else { ?>

        <select name="rol">
            <option value="docente" <?php if($user['rol']=="docente") echo "selected"; ?>>Docente</option>
            <option value="estudiante" <?php if($user['rol']=="estudiante") echo "selected"; ?>>Estudiante</option>
            <option value="coordinador" <?php if($user['rol']=="coordinador") echo "selected"; ?>>Coordinador</option>
        </select>

    <?php } ?>

    <br><br>
    <button type="submit">Actualizar</button>

</form>

<br>
<a href="ver_usuarios.php">Volver</a>

</body>
</html>