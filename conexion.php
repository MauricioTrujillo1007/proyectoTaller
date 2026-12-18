<?php
// Conexión central a la base de datos.
// En producción define DB_HOST, DB_USER, DB_PASS y DB_NAME como variables de entorno.
$conexion = new mysqli(
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASS') ?: '',
    getenv('DB_NAME') ?: 'taller'
);

if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}

$conexion->set_charset('utf8mb4');
