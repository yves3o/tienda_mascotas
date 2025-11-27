<?php

include "conexion.php"; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $tipo   = $_POST['tipo'] ?? '';
    $precio = $_POST['precio'] ?? '';

    if ($nombre != '' && $tipo != '' && $precio != '') {

        $sql = "INSERT INTO productos (nombre, categoria, precio, stock, descripcion, imagen, fecha_registro) 
                VALUES (?, ?, ?, 0, '', '', NOW())";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssd", $nombre, $tipo, $precio);

        if ($stmt->execute()) {
            echo "<h2>Registro guardado con éxito.</h2>";
            echo "<a href='mostrar.php'>Ver registros</a><br>";
            echo "<a href='index.html'>Volver al inicio</a>";
        } else {
            echo "Error al guardar: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "<h3>Por favor complete todos los campos.</h3>";
        echo "<a href='index.html'>Volver</a>";
    }
}
?>
