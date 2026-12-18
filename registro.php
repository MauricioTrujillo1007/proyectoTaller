<?php
require 'conexion.php';

$nombre = trim($_POST['nombre'] ?? '');
$ap_paterno = trim($_POST['ap_paterno'] ?? '');
$ap_materno = trim($_POST['ap_materno'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$contraseña = $_POST['contraseña'] ?? '';
$contraseña2 = $_POST['contraseña2'] ?? '';

if ($contraseña !== $contraseña2) {
    echo 'Las contraseñas no coinciden. <a href="registro.html">Volver</a>';
    exit();
}

$stmt = $conexion->prepare('SELECT id_usuarios FROM usuarios WHERE correo = ?');
$stmt->bind_param('s', $correo);
$stmt->execute();

if ($stmt->get_result()->num_rows > 0) {
    echo 'El correo electrónico ya está en uso. <a href="registro.html">Volver</a>';
    exit();
}
$stmt->close();

$contrasena_cod = password_hash($contraseña, PASSWORD_DEFAULT);
$stmt = $conexion->prepare(
    'INSERT INTO usuarios (nombre_usuario, ap_paterno, ap_materno, correo, contraseña) VALUES (?, ?, ?, ?, ?)'
);
$stmt->bind_param('sssss', $nombre, $ap_paterno, $ap_materno, $correo, $contrasena_cod);
$stmt->execute();
$stmt->close();

header('Location: index.html');
exit();
