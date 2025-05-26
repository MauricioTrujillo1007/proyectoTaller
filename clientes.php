<?php
$conexion = new mysqli("localhost","root","","taller");

if($conexion->connect_error) {
    die("Error". $conexion->connect_error);
}

// Insertar un nuevo cliente
if($_SERVER['REQUEST_METHOD'] == "POST") {
    $nombre_cliente = $_POST['nombre_cliente'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];

    $sql = "INSERT INTO clientes (nombre_cliente, telefono, correo)
                    VALUES (?,?,?)";
    
    $stmt = $conexion->prepare($sql);

    if($stmt === false) {
        die("Error". $conexion->connect_error);
    }

    $stmt->bind_param("sss", $nombre_cliente, $telefono, $correo);

    if($stmt->execute()) {
    } else {
        echo"Error". $stmt->error;
    }
    $stmt->close();
}
//obtener lista de clientes
$sqlClientes = "SELECT nombre_cliente, telefono, correo FROM clientes";

$resultClientes = $conexion->query($sqlClientes);

if($resultClientes===false) {
    die("Error". $conexion->error);
}

$clientes = $resultClientes->fetch_all(MYSQLI_ASSOC);

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trumar</title>
    <link rel="stylesheet" href="Style/apartados.css">
</head>
<body>
    <h1>Clientes</h1>
    <div class="links">
        <a href="menu.html" class="btn">Inicio</a>
        <a href="trabajos.php" class="btn">Trabajos</a>
        <a href="refacciones.php" class="btn">Refacciones</a>
        <a href="historialRefaccionesCompras.php" class="btn">Historial de compras de refacciones</a>
        <a href="historialRefaccionesVentas.php" class="btn">Historial de ventas de refacciones</a>
        <a href="index.html" class="btn">Salir</a>
    </div>

    <form method="post" class="formulario">
        <div>
            <input class="formulario_input" type="text" name="nombre_cliente" placeholder="Nombre">
            <input class="formulario_input" type="tel" name="telefono" placeholder="Telefono">
            <input class="formulario_input" type="email" name="correo" placeholder="Correo">
            <div class="frame">
                <button class="btn2" type="submit">Agregar</button>
            </div>
        </div>
    </form>

    <div class="tablas">

        <table border="2">
            <tr>
                <th>Nombre</th>
                <th>Telefono</th>
                <th>Correo</th>
            </tr>
            <?php foreach($clientes as $cliente): ?>
        <tr>
            <td><?php echo htmlspecialchars($cliente['nombre_cliente']); ?></td>
            <td><?php echo htmlspecialchars($cliente['telefono']); ?></td>
            <td><?php echo htmlspecialchars($cliente['correo']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>