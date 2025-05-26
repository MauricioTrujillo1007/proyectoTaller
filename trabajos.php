<?php
$conexion = new mysqli("localhost", "root", "", "taller");

if ($conexion->connect_error) {
    die("Error" . $conexion->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cliente = $_POST['cliente'];
    $marca = $_POST['marca'];
    $submarca = $_POST['submarca'];
    $placas = $_POST['placas'];
    $color = $_POST['color'];
    $descripcion = $_POST['descripcion'];
    $fecha_entrada = $_POST['fecha_entrada'];
    $fecha_salida = $_POST['fecha_salida'];
    $total = $_POST['total'];

    $sqlTrabajos = "INSERT INTO trabajos (cliente, marca, submarca, placas, color, descripcion, fecha_entrada, fecha_salida, total)
                        VALUE (?,?,?,?,?,?,?,?,?)";

    $stmt = $conexion->prepare($sqlTrabajos);

    if ($stmt === false) {
        die("Error" . $sqlTrabajos);
    }

    $stmt->bind_param("sssssssss", $cliente, $marca, $submarca, $placas, $color, $descripcion, $fecha_entrada, $fecha_salida, $total);

    if ($stmt->execute()) {
    } else {
        echo "Error" . $stmt->error;
    }
    $stmt->close();
}

$sqlTrabajo = "SELECT cliente,marca, submarca, placas, color, descripcion, fecha_entrada, fecha_salida,total
                FROM trabajos";

$resultTrabajo = $conexion->query($sqlTrabajo);

if ($resultTrabajo === false) {
    die("Error" . $sqlTrabajo);
}

$Trabajos = $resultTrabajo->fetch_all(MYSQLI_ASSOC);

$conexion->close();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRUMAR</title>
    <link rel="stylesheet" href="Style/apartados.css">
</head>

<body>
    <h1>Trabajos</h1>
    <div class="links">
        <a href="menu.html" class="btn">Inicio</a>
        <a href="clientes.php" class="btn">Clientes</a>
        <a href="refacciones.php" class="btn">Refacciones</a>
        <a href="historialRefaccionesCompras.php" class="btn">Historial de compras de refacciones</a>
        <a href="historialRefaccionesVentas.php" class="btn">Historial de ventas de refacciones</a>
        <a href="index.html" class="btn">Salir</a>
    </div>
    <form method="post" class="formulario">
        <div>
            <input class="formulario_input" type="text" name="cliente" placeholder="Cliente">
            <input class="formulario_input" type="text" name="marca" placeholder="Marca">
            <input class="formulario_input" type="text" name="submarca" placeholder="Submarca">
            <input class="formulario_input" type="text" name="placas" placeholder="Placas">
            <input class="formulario_input" type="text" name="color" placeholder="Color">
            <input class="formulario_input" type="number" name="total" placeholder="Total">
            <textarea class="formulario_textarea" name="descripcion" placeholder="Descripcion"></textarea>
            <label>Fecha de entrada</label>
            <input class="formulario_input" type="date" name="fecha_entrada">
            <label>Fecha de salida</label>
            <input class="formulario_input" type="date" name="fecha_salida">
            <div class="frame">

                <button class="btn2" type="submit">Agregar</button>
            </div>
        </div>
    </form>
<div class="tablas">

    <table border="2">
        <tr>
            <th>Cliente</th>
            <th>Marca</th>
            <th>Submarca</th>
            <th>Placas</th>
            <th>Color</th>
            <th>Fecha de entrada</th>
            <th>Fecha de salida</th>
            <th>Total</th>
            <th>Descrpcion</th>
        </tr>
        
        <?php foreach ($Trabajos as $trabajo): ?>
            <tr>
                <td><?php echo htmlspecialchars($trabajo['cliente']); ?></td>
                <td><?php echo htmlspecialchars($trabajo['marca']); ?></td>
                <td><?php echo htmlspecialchars($trabajo['submarca']); ?></td>
                <td><?php echo htmlspecialchars($trabajo['placas']); ?></td>
                <td><?php echo htmlspecialchars($trabajo['color']); ?></td>
                <td><?php echo htmlspecialchars($trabajo['fecha_entrada']); ?></td>
                <td><?php echo htmlspecialchars($trabajo['fecha_salida']); ?></td>
                <td><?php echo htmlspecialchars($trabajo['total']); ?></td>
                <td><?php echo htmlspecialchars($trabajo['descripcion']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    </body>
    
</html>