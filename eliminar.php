<?php
// eliminar.php - Eliminar un coche de la base de datos
// Basado en el PDF: DELETE

$conexion = mysqli_connect("localhost", "root", "", "taller_coches");

if (!$conexion) {
    die("No se puede conectar con el servidor: " . mysqli_connect_error());
}

$mensaje = "";
$mostrar_busqueda = true;

// Paso 1: Si llega un ID por GET, mostrar confirmación
if (isset($_GET["id"]) && !isset($_POST["confirmar"])) {
    $id = trim(strip_tags($_GET["id"]));
    
    // Buscar el coche para mostrar sus datos
    $sql = "SELECT * FROM coches WHERE id = $id";
    $consulta = mysqli_query($conexion, $sql);
    $nfilas = mysqli_num_rows($consulta);
    
    if ($nfilas == 1) {
        $fila = mysqli_fetch_assoc($consulta);
        $mostrar_busqueda = false;
        ?>
        <html>
        <head>
            <title>Eliminar coche</title>
        </head>
        <body>
            <h1>🗑️ Eliminar coche</h1>
            <p>¿Estás seguro de que quieres eliminar el siguiente coche?</p>
            <p><strong>ID:</strong> <?php echo $fila["id"]; ?></p>
            <p><strong>Marca:</strong> <?php echo $fila["marca"]; ?></p>
            <p><strong>Modelo:</strong> <?php echo $fila["modelo"]; ?></p>
            <p><strong>Año:</strong> <?php echo $fila["año"]; ?></p>
            <p><strong>Color:</strong> <?php echo $fila["color"]; ?></p>
            <p><strong>Precio:</strong> <?php echo $fila["precio"]; ?> €</p>
            
            <form method="POST" action="">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="submit" name="confirmar" value="✅ Sí, eliminar">
                <input type="button" value="❌ Cancelar" onclick="location.href='listar.php'">
            </form>
            <br><a href="listar.php">← Volver al listado</a>
        </body>
        </html>
        <?php
        mysqli_close($conexion);
        exit;
    } else {
        $mensaje = "<p style='color:red;'>No se encontró el coche con ID: $id</p>";
    }
}

// Paso 2: Si se confirma la eliminación, hacer DELETE
if (isset($_POST["confirmar"])) {
    $id = trim(strip_tags($_POST["id"]));
    
    // Instrucción DELETE (como en el PDF)
    $sql = "DELETE FROM coches WHERE id = $id";
    $resultado = mysqli_query($conexion, $sql);
    
    if ($resultado) {
        $mensaje = "<p style='color:green;'>✅ Coche eliminado correctamente.</p>";
        $mostrar_busqueda = false;
    } else {
        $mensaje = "<p style='color:red;'>Error al eliminar: " . mysqli_error($conexion) . "</p>";
    }
}
?>
<html>
<head>
    <title>Eliminar coche</title>
</head>
<body>
    <h1>🗑️ Eliminar coche</h1>
    
    <?php echo $mensaje; ?>
    
    <?php if ($mostrar_busqueda): ?>
        <form method="GET" action="">
            <label>ID del coche a eliminar:</label>
            <input type="number" name="id" required>
            <input type="submit" value="Buscar y eliminar">
        </form>
    <?php endif; ?>
    
    <br>
    <a href="listar.php">← Ver listado de coches</a><br>
    <a href="menu.html">← Volver al menú</a>
</body>
</html>
<?php mysqli_close($conexion); ?>