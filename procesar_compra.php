<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_producto = isset($_POST['id_producto']) ? (int)$_POST['id_producto'] : 0;
    $nombre_apellido = $conexion->real_escape_string($_POST['nombre_apellido']);
    $email = $conexion->real_escape_string($_POST['email']);
    $telefono = $conexion->real_escape_string($_POST['telefono']);
    $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 1;

    $consulta = "SELECT * FROM productos WHERE id = $id_producto";
    $resultado = $conexion->query($consulta);

    if ($resultado->num_rows > 0) {
        $producto = $resultado->fetch_assoc();

        if ($cantidad <= $producto['stock']) {

            $total = $producto['precio'] * $cantidad;
            $fecha_compra = date('Y-m-d H:i:s');

            $sql = "INSERT INTO venta 
                    (id_producto, nombre_apellido, email, telefono, cantidad, total, fecha)
                    VALUES
                    ($id_producto, '$nombre_apellido', '$email', '$telefono', $cantidad, $total, '$fecha_compra')";

            if ($conexion->query($sql) === TRUE) {

                $nuevo_stock = $producto['stock'] - $cantidad;
                $conexion->query("UPDATE productos SET stock = $nuevo_stock WHERE id = $id_producto");

                $mensaje = "¡Compra realizada con éxito!";
            } else {
                $mensaje = "Error al registrar la compra: " . $conexion->error;
            }

        } else {
            $mensaje = "No hay suficiente stock disponible.";
        }

    } else {
        $mensaje = "Producto no encontrado.";
    }

} else {
    $mensaje = "Acceso no permitido";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Compra</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header>
        <h1><img src="img/logo.jpg" alt="hogardehuellitas" class="logo" style="height:55px"></h1>
        <nav class="menu">
            
            <a href="productos.php">Tienda</a>
            <a href="pages/adopcion.php">Adopción</a>
            <a href="pages/turnos.php">Turnos</a>
           
        </nav>
</header>

<div class="contenedor">
    <section class="tarjeta hero" style="text-align:center;">
        <h1>Resultado de la compra</h1>
        <p><?php echo $mensaje; ?></p>
        <a href="productos.php" class="btn-secundario">Volver a la tienda</a>
    </section>
</div>

</body>
</html>
