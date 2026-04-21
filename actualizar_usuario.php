<?php
include("conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$password = $_POST['password'];
$rol = $_POST['rol'];

$sql = "UPDATE usuarios 
SET nombre='$nombre', correo='$correo', password='$password', rol='$rol'
WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: ver_usuarios.php");
    exit();
} else {
    echo "Error al actualizar";
}
?>