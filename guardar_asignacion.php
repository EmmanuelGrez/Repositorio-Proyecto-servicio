<?php
session_start();
include("conexion.php");

// Validar que vienen datos
if (!isset($_POST['materia']) || !isset($_POST['docente'])) {
    echo "Acceso no válido";
    exit();
}

// Solo admin
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] != "administrador") {
    header("Location: login.html");
    exit();
}

$materia = $_POST['materia'];
$docente = $_POST['docente'];

$sql = "UPDATE materias SET id_docente=$docente WHERE id=$materia";

if ($conn->query($sql) === TRUE) {
    header("Location: ver_materias.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>