<?php
include 'conexion.php';

$producto_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$producto = null;

if ($producto_id > 0) {
    $consulta = "SELECT * FROM productos WHERE id = $producto_id";
    $resultado = $conexion->query($consulta);
    if ($resultado->num_rows > 0) {
        $producto = $resultado->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmar compra</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header>
    <h1><img src="img/logo.jpg" alt="hogardehuellitas" class="logo" style="height:55px"></h1>
    <nav class="menu">
        <a href="index.php">Inicio</a>
        <a href="productos.php">Tienda</a>
        <a href="adopcion/pages/adopcion.php">Adopción</a>
        <a href="turnos.php">Turnos</a>
    </nav>
</header>

<div class="contenedor">

    <?php if ($producto): ?>
        <section class="tarjeta">
            <h1>Comprar: <?php echo $producto['nombre']; ?></h1>
            <img src="img/<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['nombre']; ?>" style="width:200px; aspect-ratio:1/1; object-fit:cover; border-radius:12px;">
            <p><strong>Precio:</strong> $<?php echo $producto['precio']; ?></p>
        </section>

        <section class="tarjeta">
            <h2>Finalizar compra</h2>
            <form action="procesar_compra.php" method="POST">
                <input type="hidden" name="id_producto" value="<?php echo $producto['id']; ?>">

                <label>Nombre y Apellido:</label>
                <input type="text" name="nombre_apellido" required>

                <label>Email:</label>
                <input type="email" name="email" required>

                <label>Teléfono:</label>
                <input type="text" name="telefono" required>

                <label>Cantidad:</label>
                <input type="number" name="cantidad" min="1" max="<?php echo $producto['stock']; ?>" value="1" required>

                <button type="submit" class="btn-secundario">Comprar</button>
            </form>
        </section>

    <?php else: ?>
        <p style="text-align:center; width:100%; opacity:0.6;">Producto no encontrado.</p>
    <?php endif; ?>

</div>

</body>
</html>
