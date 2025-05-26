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

// Insertar una nueva compra si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre_compra = $_POST['nombre_compra'];
    $fecha_compra = $_POST['fecha_compra'];
    $costo_compra = $_POST['costo_compra'];
    $cantidad_compra = $_POST['cantidad_compra'];
    $id_tRefa = $_POST['id_tRefa'];

    $sqlCompras = "INSERT INTO historialCompras (nombre_compra, fecha_compra, costo_compra, cantidad_compra, id_tRefa)
                VALUE (?,?,?,?,?)";

    $stmt = $conexion->prepare($sqlCompras);

    if ($stmt === false) {
        die("Error" . $conexion->error);
    }

    $stmt->bind_param('ssssi', $nombre_compra, $fecha_compra, $costo_compra, $cantidad_compra, $id_tRefa);

    if ($stmt->execute()) {

    } else {
        echo "Error" . $stmt->error;
    }
    $stmt->close();

    
}

// Obtener la lista de compras con el tipo
$sqlhCompra = "
                SELECT h.nombre_compra, h.fecha_compra, h.costo_compra, h.cantidad_compra, t.nombre_refa
                FROM historialCompras h
                JOIN tiposRefa t ON h.id_tRefa = t.id_tRefa";

$resulthCompra = $conexion->query($sqlhCompra);

if ($resulthCompra === false) {
    die("Error" . $conexion->error);
}

// Insertar una nueva venta si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $nombre_venta = $_GET['nombre_venta'];
    $fecha_venta = $_GET['fecha_venta'];
    $costo_venta = $_GET['costo_venta'];
    $cantidad_venta = $_GET['cantidad_venta'];
    $id_tRefa = $_GET['id_tRefa'];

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
}

$hisCompras = $resulthCompra->fetch_all(MYSQLI_ASSOC);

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

</head>

<body>
    <h1>Historial de refacciones</h1>
    <form method="post">
        <label>Tipo</label>
        <select name="id_tRefa" required>
            <option value="nada">Selecciona un tipo</option>
            <?php foreach ($tipos as $tipo): ?>
                <option value="<?php echo htmlspecialchars($tipo['id_tRefa']); ?>">
                    <?php echo htmlspecialchars($tipo['nombre_refa']) ?>
                </option>
            <?php endforeach; ?>
        </select><br>

        <label>Nombre</label>
        <input type="text" name="nombre_compra"><br>

        <label>Fecha de compra</label>
        <input type="date" name="fecha_compra"><br>

        <label>Precio de compra</label>
        <input type="text" name="costo_compra"><br>
        
        <label>Cantidad</label>
        <input type="number" name="cantidad_compra"><br>
        
        <input type="submit" value="Guardar">
    </form>
    
    <br>
    <h2>Compras</h2>
    <table border="2">
        <tr>
            <th>Tipo</th>
            <th>Nombre</th>
            <th>Fecha de compra</th>
            <th>Precio de compra</th>
            <th>Cantidad</th>
        </tr>
        <?php foreach ($hisCompras as $compra): ?>
            <tr>
                <td><?php echo htmlspecialchars($compra['nombre_refa']); ?></td>
                <td><?php echo htmlspecialchars($compra['nombre_compra']); ?></td>
                <td><?php echo htmlspecialchars($compra['fecha_compra']); ?></td>
                <td><?php echo htmlspecialchars($compra['costo_compra']); ?></td>
                <td><?php echo htmlspecialchars($compra['cantidad_compra']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table><br><br>
        
        <h2>Ventas</h2>
        <form method="get">
            <label>Tipo</label>
            <select name="id_tRefa" required>
                <option value="nada">Selecciona un tipo</option>
                <?php foreach ($tipos as $tipo): ?>
                    <option value="<?php echo htmlspecialchars($tipo['id_tRefa']); ?>">
                        <?php echo htmlspecialchars($tipo['nombre_refa']) ?>
                    </option>
                    <?php endforeach; ?>
                </select><br>
                <label>Nombre</label>
                <input type="text" name="nombre_venta"><br>
                
                <label>Fecha de venta</label>
                <input type="date" name="fecha_venta"><br>
                
                <label>Precio de venta</label>
                <input type="text" name="costo_venta"><br>
                
                <label>Cantidad</label>
                <input type="text" name="cantidad_venta"><br>

        <button type="submit">Guardar</button>
    </form>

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
</body>

</html>