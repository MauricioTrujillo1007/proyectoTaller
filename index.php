¿<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trumar</title>
</head>
<body>
    <?php
    $conexion = new mysqli("localhost","root","","taller");

    if($conexion->connect_error) {
        die("Erro". $conexion->connect_error);
    }

    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];

    $consulta = "SELECT id_usuarios, contraseña FROM usuarios WHERE correo ='$correo'";
    $resultado = $conexion->query($consulta);

    if($resultado->num_rows == 1) {
        $fila = $resultado->fetch_assoc();

        $id_usuario = $fila["id_usuario"];
        $contraseña_hash = $fila["contraseña"];

        if(password_verify($contraseña,$contraseña_hash)){
            session_start();
            $_SESSION["id_usuario"] = $id_usuario;

            header("Location: menu.html");
        }else{
            echo"El usuario o la contraseña son incorrectos <br>";
            echo"<a href=index.html>Regresar</a>";
            exit();
        }
    }else{
        echo"El usuario o la contraseña son incorrectos <br>";
        echo"<a href=index.html>Regresar</a>";
        exit();
    }

    
    ?>
</body>
</html>