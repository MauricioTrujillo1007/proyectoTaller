<?php
// Crear una nueva conexión MySQLi
$conexion = new mysqli("localhost", "root", "", "taller");

// Comprobar la conexión
if ($conexion->connect_error) {
    die("Error" . $conexion->connect_error);
}

// Obtener la lista de tipos de refacciones
$sqlTipo = "SELECT id_tRefa, nombre_refa FROM tiposRefa";
$resultTipo = $conexion->query($sqlTipo);

if ($resultTipo === false) {
    die("Error" . $conexion->error);
}

$tipos = $resultTipo->fetch_all(MYSQLI_ASSOC);


// Insertar una nueva venta si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre_venta = $_POST['nombre_venta'];
    $fecha_venta = $_POST['fecha_venta'];
    $costo_venta = $_POST['costo_venta'];
    $cantidad_venta = $_POST['cantidad_venta'];
    $id_tRefa = $_POST['id_tRefa'];

    $sqlVentas = "INSERT INTO historialVentas (nombre_venta, fecha_venta, costo_venta, cantidad_venta, id_tRefa)
                VALUE (?,?,?,?,?)";

    $stmt = $conexion->prepare($sqlVentas);

    if ($stmt === false) {
        die("Error" . $conexion->error);
    }

    $stmt->bind_param('ssssi', $nombre_venta, $fecha_venta, $costo_venta, $cantidad_venta, $id_tRefa);

    if ($stmt->execute()) {

    } else {
        echo "Error" . $stmt->error;
    }
    $stmt->close();

    $sqlUptadate = "UPDATE stockRefa
                SET stock = stock - (SELECT cantidad_venta FROM historialVentas WHERE historialVentas.nombre_venta LIKE '$nombre_venta%%')
                WHERE stockRefa.nombre_refaStock LIKE '$nombre_venta%%'";

    if ($conexion->query($sqlUptadate) === TRUE) {

    } else {
        echo "Error al actualizar: " . $conexion->error;
    }
}

// Obtener la lista de ventas con el tipo
$sqlhVenta = "
                SELECT h.nombre_venta, h.fecha_venta, h.costo_venta, h.cantidad_venta, t.nombre_refa
                FROM historialVentas h
                JOIN tiposRefa t ON h.id_tRefa = t.id_tRefa";

$resulthVenta = $conexion->query($sqlhVenta);

if ($resulthVenta === false) {
    die("Error" . $conexion->error);
}

$hisVentas = $resulthVenta->fetch_all(MYSQLI_ASSOC);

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
    <h1>Historial de venta de refacciones</h1>
    <div class="links">
        <a href="menu.html" class="btn">Inicio</a>
        <a href="trabajos.php" class="btn">Trabajos</a>
        <a href="clientes.php" class="btn">Clientes</a>
        <a href="refacciones.php" class="btn">Refacciones</a>
        <a href="historialRefaccionesCompras.php" class="btn">Historial de compras de refacciones</a>
        <a href="index.html" class="btn">Salir</a>
    </div>
    
    <form method="post" class="formulario">
        <input class="formulario_input" type="text" name="nombre_venta" placeholder="Nombre">
        <label>Fecha de venta</label>
        <input class="formulario_input" type="date" name="fecha_venta">
        <input class="formulario_input" type="text" name="costo_venta" placeholder="Precio de venta">
        <input class="formulario_input" type="text" name="cantidad_venta" placeholder="Cantidad">
        <label>Tipo</label>

        <select class="formulario_input" name="id_tRefa" required>
            <option value="nada">Selecciona un tipo</option>
            <?php foreach ($tipos as $tipo): ?>
                <option value="<?php echo htmlspecialchars($tipo['id_tRefa']); ?>">
                    <?php echo htmlspecialchars($tipo['nombre_refa']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="frame">

            <button class="btn2" type="submit">Agregar</button>
        </div>
    </form>
<div class="tablas">
    <table border="2">
        <tr>
            <th>Tipo</th>
            <th>Nombre</th>
            <th>Fecha de venta</th>
            <th>Precio de venta</th>
            <th>Cantidad</th>
        </tr>
        <?php foreach ($hisVentas as $venta): ?>
            <tr>
                <td><?php echo htmlspecialchars($venta['nombre_refa']); ?></td>
                <td><?php echo htmlspecialchars($venta['nombre_venta']); ?></td>
                <td><?php echo htmlspecialchars($venta['fecha_venta']); ?></td>
                <td><?php echo htmlspecialchars($venta['costo_venta']); ?></td>
                <td><?php echo htmlspecialchars($venta['cantidad_venta']); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>

</html>