<?php
session_start();
include("conexion.php");

// Solo administrador puede eliminar
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

$id = $_GET['id'];

// Verificar rol del usuario a eliminar
$sql_check = "SELECT rol FROM usuarios WHERE id=$id";
$result = $conn->query($sql_check);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Si es administrador, bloquear eliminación
    if ($user['rol'] == "administrador") {
        echo "No puedes eliminar un administrador";
        exit();
    }
}

// Eliminar usuario
$sql = "DELETE FROM usuarios WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: ver_usuarios.php");
    exit();
} else {
    echo "Error al eliminar";
}
?>