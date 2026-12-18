<?php
// Protege las páginas internas: sin sesión, de vuelta al login.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['id_usuario'])) {
    header('Location: index.html');
    exit();
}
