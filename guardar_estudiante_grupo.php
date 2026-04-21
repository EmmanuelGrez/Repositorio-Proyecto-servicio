<?php
session_start();
include("conexion.php");

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

if (!isset($_POST['grupo']) || !isset($_POST['estudiante'])) {
    echo "Acceso no válido";
    exit();
}

$grupo = $_POST['grupo'];
$estudiante = $_POST['estudiante'];

$sql = "INSERT INTO grupo_estudiante (id_grupo, id_estudiante)
        VALUES ($grupo, $estudiante)";

if ($conn->query($sql) === TRUE) {
    echo "Estudiante asignado correctamente";
} else {
    echo "Error: " . $conn->error;
}
?>