<?php
session_start();
include("conexion.php");

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

if (!isset($_POST['nombre']) || !isset($_POST['materia'])) {
    echo "Acceso no válido";
    exit();
}

$nombre = $_POST['nombre'];
$materia = $_POST['materia'];

$sql = "INSERT INTO grupos (nombre, id_materia)
        VALUES ('$nombre', $materia)";

if ($conn->query($sql) === TRUE) {
    header("Location: ver_grupos.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>