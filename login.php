<?php
session_start();
include("conexion.php");

if (!isset($_POST['correo']) || !isset($_POST['password'])) {
    echo "Acceso no permitido";
    exit();
}

$correo = $_POST['correo'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios WHERE correo='$correo'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if ($password == $user['password']) {

        // GUARDAMOS DATOS EN SESIÓN
        $_SESSION['usuario'] = $user['nombre'];
        $_SESSION['rol'] = $user['rol'];

        if ($user['rol'] == "administrador") {
            header("Location: admin.php");
        } elseif ($user['rol'] == "docente") {
            header("Location: docente.php");
        } elseif ($user['rol'] == "estudiante") {
            header("Location: estudiante.php");
        } elseif ($user['rol'] == "coordinador") {
            header("Location: coordinador.php");
        }
        exit();

    } else {
        echo "Contraseña incorrecta";
    }
} else {
    echo "Usuario no encontrado";
}
?>