<?php
session_start();
include("conexion.php");

if (!isset($_POST['equipo']) || !isset($_POST['estudiante'])) {
    echo "Acceso no válido";
    exit();
}

$equipo = $_POST['equipo'];
$estudiante = $_POST['estudiante'];

$sql = "INSERT INTO equipo_estudiante (id_equipo, id_estudiante)
        VALUES ($equipo, $estudiante)";

if ($conn->query($sql) === TRUE) {
    echo "Asignado correctamente";
} else {
    echo "Error: " . $conn->error;
}
?>