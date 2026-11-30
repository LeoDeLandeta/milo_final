<?php
session_start();
include 'conexion_be.php';

if (!isset($_SESSION['usuario']) || !isset($_POST['id_trofeo'])) {
    exit('error');
}

$usuario = $_SESSION['usuario'];
$id_trofeo = $_POST['id_trofeo'];

$stmt = mysqli_prepare($conexion,
  "INSERT IGNORE INTO trofeos (usuario, id_trofeo) VALUES (?, ?)");
mysqli_stmt_bind_param($stmt, "ss", $usuario, $id_trofeo);
mysqli_stmt_execute($stmt);

echo (mysqli_stmt_affected_rows($stmt) > 0) ? 'nuevo' : 'existente';
?>