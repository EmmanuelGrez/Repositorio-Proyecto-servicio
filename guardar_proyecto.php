<?php
session_start();
include("conexion.php");

if (!isset($_POST['nombre'], $_POST['descripcion'], $_POST['estado'], $_POST['equipo'])) {
    echo "Acceso no válido";
    exit();
}

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$estado = $_POST['estado'];
$equipo = $_POST['equipo'];

$sql = "INSERT INTO proyectos (nombre, descripcion, estado, id_equipo)
        VALUES ('$nombre', '$descripcion', '$estado', $equipo)";

if ($conn->query($sql) === TRUE) {
    header("Location: ver_proyectos.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>