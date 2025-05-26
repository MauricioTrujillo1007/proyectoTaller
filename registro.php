<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRUMAR</title>
</head>

<body>
    <script>
        function goBack() {
            window.history.back();
        }
    </script>

    <?php
    $conexion = new mysqli("localhost", "root", "", "taller");


    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    $nombre = $_POST["nombre"];
    $ap_paterno = $_POST["ap_paterno"];
    $ap_materno = $_POST["ap_paterno"];
    $correo = $_POST["correo"];
    $contraseña = $_POST["contraseña"];
    $contraseña2 = $_POST["contraseña2"];

    if ($contraseña != $contraseña2) {
        echo "xD";
        echo "<button onclick='goBack()'>Volver</button>";
        exit();
    }

    $consulta = "SELECT * FROM usuarios WHERE correo = '$correo'";

    if ($conexion->query($consulta)->num_rows > 0) {
        echo "<div class='alert alert-danger'>El correo electrónico ya está en uso.</div>";
        echo "<button onclick='goBack()'>Volver</button>";
        exit();
    }

    $contrasena_cod = password_hash($contraseña, PASSWORD_DEFAULT);
    $consulta = "INSERT INTO usuarios (nombre_usuario, ap_paterno,ap_materno ,correo, contraseña) VALUES ('$nombre', '$ap_paterno', '$ap_materno', '$correo', '$contrasena_cod');";
    $conexion->query($consulta);

    header("Location: index.html");
    ?>
</body>

</html>