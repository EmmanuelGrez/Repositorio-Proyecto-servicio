<?php
session_start();
include("conexion.php");

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

if (!isset($_POST['nombre']) || !isset($_POST['grupo'])) {
    echo "Acceso no válido";
    exit();
}

$nombre = $_POST['nombre'];
$grupo = $_POST['grupo'];

$sql = "INSERT INTO equipos (nombre, id_grupo)
        VALUES ('$nombre', $grupo)";

if ($conn->query($sql) === TRUE) {
    header("Location: ver_equipos.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>