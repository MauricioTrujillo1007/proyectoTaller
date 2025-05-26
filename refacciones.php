<?php
$conexion = new mysqli("localhost","root","","taller");

if($conexion->connect_error) {
    die("Error". $conexion->connect_error);
}

$sqlTipo = "SELECT id_tRefa, nombre_refa FROM tiposRefa";
$resultTipo = $conexion->query($sqlTipo);

if($resultTipo === false) {
    die("Error". $conexion->connect_error);
}

$tipos = $resultTipo->fetch_all(MYSQLI_ASSOC);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nombre_Srefa = $_POST['nombre_refaStock'];
    $stock = $_POST['stock'];
    $dueño = $_POST['dueño'];
    $id_tRefa = $_POST['id_tRefa'];

    $sqlStock ="INSERT INTO stockRefa(nombre_refaStock, stock, dueño, id_tRefa)
                VALUES (?,?,?,?)";
    
    $stmt = $conexion->prepare($sqlStock);

    if($stmt === false) {
        die("Error". $conexion->error);
    }

    $stmt->bind_param("sssi", $nombre_Srefa, $stock, $dueño, $id_tRefa);

    if($stmt->execute()) {
    } else {
        echo"Error". $stmt->error;
    }
    $stmt->close();
}

$sqlStocks ="
            SELECT s.nombre_refaStock, s.stock, s.dueño, t.nombre_refa
            FROM stockRefa s
            JOIN tiposrefa t ON s.id_tRefa =  t.id_tRefa";

$resultStocks = $conexion->query($sqlStocks);

if($resultStocks === false) {
    die("Error". $conexion->error);
}

$sRefas = $resultStocks->fetch_all(MYSQLI_ASSOC);

$conexion->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trumar</title>
    <link rel="stylesheet" href="Style/apartados.css">
</head>
<body>
    <div class="todo">

        <h1>Refacciones</h1>
        <div class="links">
            <a href="menu.html" class="btn">Inicio</a>
            <a href="trabajos.php" class="btn">Trabajos</a>
        <a href="clientes.php" class="btn">Clientes</a>
        <a href="historialRefaccionesCompras.php" class="btn">Historial de compras de refacciones</a>
        <a href="historialRefaccionesVentas.php" class="btn">Historial de ventas de refacciones</a>
        <a href="index.html" class="btn">Salir</a>
    </div>
   <form method="post" class="formulario">
       
       <input class="formulario_input" type="text" name="nombre_refaStock" placeholder="Nombre">
       <input class="formulario_input" type="number" name="stock" placeholder="Cantidad incial">
       <input class="formulario_input" type="text" name="dueño" placeholder="Dueño">
       <label>Tipo</label>
       <select class="formulario_input" name="id_tRefa" required>
           <option value="nada">Selecciona un tipo</option>
               <?php foreach ($tipos as $tipo): ?>
                   <option value="<?php echo htmlspecialchars($tipo['id_tRefa']); ?>">
                       <?php echo htmlspecialchars($tipo['nombre_refa']) ?>
                       </option>
               <?php endforeach; ?>
       </select><br>
        <div class="frame">
                <button class="btn2" type="submit">Agregar</button>
            </div>
   </form>
                <div class="tablas">

                    <table border="2" class="table_no">
                        <tr>
                            <th>Tipo</th>
                            <th>Nombre</th>
        <th>Stock</th>
        <th>Dueño</th>
    </tr>
    <?php foreach ($sRefas as $sRefa): ?>
        <tr>
            <td><?php echo htmlspecialchars($sRefa['nombre_refa']); ?></td>
            <td><?php echo htmlspecialchars($sRefa['nombre_refaStock']); ?></td>
            <td><?php echo htmlspecialchars($sRefa['stock']); ?></td>
            <td><?php echo htmlspecialchars($sRefa['dueño']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</div>
</body>
</html>