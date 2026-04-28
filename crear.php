<?php
// crear.php - Insertar un nuevo coche en la base de datos
// Basado en las funciones del PDF: mysql_connect, mysql_select_db, mysql_query

// 1. Conectar con el servidor de bases de datos
$conexion = mysqli_connect("127.0.0.1", "root", "", "taller_coches");

// Comprobar la conexión
if (!$conexion) {
    die("No se puede conectar con el servidor: " . mysqli_connect_error());
}

// Variable para controlar si se ha enviado el formulario
$insertado = false;

// 2. Si se ha enviado el formulario (procesar datos)
if (isset($_POST["enviar"])) {
    // Recoger y limpiar los datos del formulario
    $marca = trim(strip_tags($_POST["marca"]));
    $modelo = trim(strip_tags($_POST["modelo"]));
    $año = trim(strip_tags($_POST["año"]));
    $color = trim(strip_tags($_POST["color"]));
    $precio = trim(strip_tags($_POST["precio"]));

    // Validar que no haya campos vacíos
    if ($marca != "" && $modelo != "" && $año != "" && $color != "" && $precio != "") {
        // 3. Enviar la instrucción SQL a la base de datos (INSERT)
        $sql = "INSERT INTO coches (marca, modelo, año, color, precio) 
                VALUES ('$marca', '$modelo', '$año', '$color', '$precio')";
        
        $resultado = mysqli_query($conexion, $sql);
        
        if ($resultado) {
            $insertado = true;
        } else {
            echo "<p>Error al insertar: " . mysqli_error($conexion) . "</p>";
        }
    } else {
        echo "<p>Todos los campos son obligatorios.</p>";
    }
}

// 4. Cerrar la conexión (al final del todo)
// NOTA: La cerramos después de mostrar el formulario o el mensaje
?>
<html>
<head>
    <title>Crear nuevo coche</title>
</head>
<body>
    <h1>➕ Añadir nuevo coche</h1>
    
    <?php if ($insertado): ?>
        <p style="color:green;">✅ Coche insertado correctamente.</p>
        <p><a href="listar.php">Ver listado de coches</a></p>
        <p><a href="crear.php">Añadir otro coche</a></p>
    <?php else: ?>
        <form method="POST" action="">
            <label>Marca:</label>
            <input type="text" name="marca" required><br><br>
            
            <label>Modelo:</label>
            <input type="text" name="modelo" required><br><br>
            
            <label>Año:</label>
            <input type="number" name="año" required><br><br>
            
            <label>Color:</label>
            <input type="text" name="color" required><br><br>
            
            <label>Precio (€):</label>
            <input type="text" name="precio" required><br><br>
            
            <input type="submit" name="enviar" value="Guardar coche">
            <input type="button" value="Cancelar" onclick="location.href='menu.html'">
        </form>
    <?php endif; ?>
    
    <br>
    <a href="menu.html">← Volver al menú</a>
</body>
</html>
<?php mysqli_close($conexion); ?>