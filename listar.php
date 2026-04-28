<?php
// listar.php - Mostrar todos los coches de la base de datos
// Basado en el PDF: mysql_query, mysql_num_rows, mysql_fetch_assoc

// 1. Conectar con el servidor
$conexion = mysqli_connect("localhost", "root", "", "taller_coches");

if (!$conexion) {
    die("No se puede conectar con el servidor: " . mysqli_connect_error());
}

// 2. Enviar la instrucción SELECT
$sql = "SELECT * FROM coches ORDER BY id DESC";
$consulta = mysqli_query($conexion, $sql);

// 3. Obtener el número de filas
$nfilas = mysqli_num_rows($consulta);
?>
<html>
<head>
    <title>Listado de coches</title>
</head>
<body>
    <h1>📋 Listado de coches</h1>
    
    <?php if ($nfilas == 0): ?>
        <p>No hay coches en la base de datos.</p>
        <p><a href="crear.php">Añadir el primer coche</a></p>
    <?php else: ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr bgcolor="#CCCCCC">
                <th>ID</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Año</th>
                <th>Color</th>
                <th>Precio (€)</th>
            </tr>
            <?php
            // 4. Obtener y procesar los resultados con mysql_fetch_assoc
            for ($i = 0; $i < $nfilas; $i++) {
                $fila = mysqli_fetch_assoc($consulta);
                echo "<tr>";
                echo "<td>" . $fila["id"] . "</td>";
                echo "<td>" . $fila["marca"] . "</td>";
                echo "<td>" . $fila["modelo"] . "</td>";
                echo "<td>" . $fila["año"] . "</td>";
                echo "<td>" . $fila["color"] . "</td>";
                echo "<td>" . number_format($fila["precio"], 2) . " €</td>";
                echo "</tr>";
            }
            ?>
        </table>
    <?php endif; ?>
    
    <br>
    <a href="menu.html">← Volver al menú</a>
</body>
</html>
<?php
// 5. Cerrar la conexión
mysqli_close($conexion);
?>