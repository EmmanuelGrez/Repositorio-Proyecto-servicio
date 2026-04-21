<?php
session_start();
include("conexion.php");

if (!isset($_FILES['archivo']) || !isset($_POST['proyecto'])) {
    echo "Error en datos";
    exit();
}

$proyecto = $_POST['proyecto'];

// Nombre del archivo
$nombreArchivo = $_FILES['archivo']['name'];
$rutaTemporal = $_FILES['archivo']['tmp_name'];

// Ruta donde se guarda
$rutaDestino = "uploads/" . $nombreArchivo;

// Mover archivo
if (move_uploaded_file($rutaTemporal, $rutaDestino)) {

    // Guardar en BD
    $sql = "INSERT INTO evidencias (archivo, id_proyecto)
            VALUES ('$nombreArchivo', $proyecto)";

    if ($conn->query($sql) === TRUE) {
        echo "Archivo subido correctamente";
    } else {
        echo "Error en BD";
    }

} else {
    echo "Error al subir archivo";
}
?>