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


$sqlUptadate ="UPDATE stockRefa
                SET stock = stock + (SELECT cantidad_compra FROM historialCompras WHERE historialCompras.nombre_compra LIKE '$nombre_compra%%')
                WHERE stockRefa.nombre_refaStock LIKE '$nombre_compra%%'";

    if ($conexion->query($sqlUptadate) === TRUE) {
        
    } else {
        echo "Error al actualizar: " . $conexion->error;
    }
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


$hisCompras = $resulthCompra->fetch_all(MYSQLI_ASSOC);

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
    <h1>Historial de compra de refacciones</h1>
    <div class="links">
        <a href="menu.html" class="btn">Inicio</a>
        <a href="trabajos.php" class="btn">Trabajos</a>
        <a href="clientes.php" class="btn">Clientes</a>
        <a href="refacciones.php" class="btn">Refacciones</a>
        <a href="historialRefaccionesVentas.php" class="btn">Historial de ventas de refacciones</a>
        <a href="index.html" class="btn">Salir</a>
    </div>
    <form method="post" class="formulario">
                
        <input class="formulario_input" type="text" name="nombre_compra" placeholder="Nombre">
        <label>Fecha de compra</label>
        <input class="formulario_input" type="date" name="fecha_compra">
        <input class="formulario_input" type="text" name="costo_compra" placeholder="Precio de compra">
        <input class="formulario_input" type="number" name="cantidad_compra" placeholder="Cantidad">
        <label>Tipo</label>
        <select class="formulario_input" name="id_tRefa" required>
            <option class="opcion" value="nada">Selecciona un tipo</option>
            <?php foreach ($tipos as $tipo): ?>
                <option class="opcion" value="<?php echo htmlspecialchars($tipo['id_tRefa']); ?>">
                    <?php echo htmlspecialchars($tipo['nombre_refa']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        
        <div class="frame">

                <button class="btn2" type="submit">Agregar</button>
            </div>
    </form>
    
    <br>
    <div class="tablas">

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
        </table>
    </div>
        
        
</body>

</html>