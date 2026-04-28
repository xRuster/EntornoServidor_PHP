<?php
// editar.php - Modificar los datos de un coche existente
// Basado en el PDF: UPDATE y recuperación de datos

$conexion = mysqli_connect("localhost", "root", "", "taller_coches");

if (!$conexion) {
    die("No se puede conectar con el servidor: " . mysqli_connect_error());
}

$mensaje = "";
$coche_encontrado = false;
$id = "";

// Paso 1: Si llega un ID por GET, mostrar el formulario con los datos
if (isset($_GET["id"])) {
    $id = trim(strip_tags($_GET["id"]));
    
    // Buscar el coche
    $sql = "SELECT * FROM coches WHERE id = $id";
    $consulta = mysqli_query($conexion, $sql);
    $nfilas = mysqli_num_rows($consulta);
    
    if ($nfilas == 1) {
        $coche_encontrado = true;
        $fila = mysqli_fetch_assoc($consulta);
        $marca = $fila["marca"];
        $modelo = $fila["modelo"];
        $año = $fila["año"];
        $color = $fila["color"];
        $precio = $fila["precio"];
    } else {
        $mensaje = "No se encontró el coche con ID: $id";
    }
}

// Paso 2: Si se envía el formulario, actualizar los datos (UPDATE)
if (isset($_POST["actualizar"])) {
    $id = trim(strip_tags($_POST["id"]));
    $marca = trim(strip_tags($_POST["marca"]));
    $modelo = trim(strip_tags($_POST["modelo"]));
    $año = trim(strip_tags($_POST["año"]));
    $color = trim(strip_tags($_POST["color"]));
    $precio = trim(strip_tags($_POST["precio"]));
    
    if ($marca != "" && $modelo != "" && $año != "" && $color != "" && $precio != "") {
        // Instrucción UPDATE (como en el PDF)
        $sql = "UPDATE coches 
                SET marca = '$marca', 
                    modelo = '$modelo', 
                    año = $año, 
                    color = '$color', 
                    precio = $precio 
                WHERE id = $id";
        
        $resultado = mysqli_query($conexion, $sql);
        
        if ($resultado) {
            $mensaje = "<p style='color:green;'>✅ Coche actualizado correctamente.</p>";
            $coche_encontrado = false; // Ocultar formulario
        } else {
            $mensaje = "<p style='color:red;'>Error al actualizar: " . mysqli_error($conexion) . "</p>";
        }
    } else {
        $mensaje = "<p style='color:red;'>Todos los campos son obligatorios.</p>";
    }
}
?>
<html>
<head>
    <title>Editar coche</title>
</head>
<body>
    <h1>✏️ Editar coche</h1>
    
    <?php echo $mensaje; ?>
    
    <?php if (!$coche_encontrado && !isset($_POST["actualizar"])): ?>
        <!-- Formulario para buscar el ID -->
        <form method="GET" action="">
            <label>ID del coche a editar:</label>
            <input type="number" name="id" required>
            <input type="submit" value="Buscar">
        </form>
    <?php endif; ?>
    
    <?php if ($coche_encontrado): ?>
        <!-- Formulario de edición -->
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            
            <label>Marca:</label>
            <input type="text" name="marca" value="<?php echo $marca; ?>" required><br><br>
            
            <label>Modelo:</label>
            <input type="text" name="modelo" value="<?php echo $modelo; ?>" required><br><br>
            
            <label>Año:</label>
            <input type="number" name="año" value="<?php echo $año; ?>" required><br><br>
            
            <label>Color:</label>
            <input type="text" name="color" value="<?php echo $color; ?>" required><br><br>
            
            <label>Precio (€):</label>
            <input type="text" name="precio" value="<?php echo $precio; ?>" required><br><br>
            
            <input type="submit" name="actualizar" value="Actualizar coche">
            <input type="button" value="Cancelar" onclick="location.href='listar.php'">
        </form>
    <?php endif; ?>
    
    <br>
    <a href="listar.php">← Ver listado de coches</a><br>
    <a href="menu.html">← Volver al menú</a>
</body>
</html>
<?php mysqli_close($conexion); ?>