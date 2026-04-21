<?php
session_start();
include("conexion.php");

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

if (!isset($_POST['nombre'])) {
    echo "Acceso no válido";
    exit();
}

$nombre = $_POST['nombre'];

$sql = "INSERT INTO materias (nombre) VALUES ('$nombre')";

if ($conn->query($sql) === TRUE) {
    header("Location: ver_materias.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>