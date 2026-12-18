<?php
session_start();
require 'conexion.php';

$correo = trim($_POST['correo'] ?? '');
$contraseña = $_POST['contraseña'] ?? '';

$stmt = $conexion->prepare('SELECT id_usuarios, contraseña FROM usuarios WHERE correo = ?');
$stmt->bind_param('s', $correo);
$stmt->execute();
$resultado = $stmt->get_result();
$fila = $resultado->fetch_assoc();

if ($fila && password_verify($contraseña, $fila['contraseña'])) {
    session_regenerate_id(true);
    $_SESSION['id_usuario'] = $fila['id_usuarios'];
    header('Location: menu.php');
    exit();
}

echo 'El usuario o la contraseña son incorrectos <br>';
echo '<a href="index.html">Regresar</a>';
