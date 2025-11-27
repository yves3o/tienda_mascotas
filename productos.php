<?php
include 'conexion.php';

$consulta = "SELECT * FROM productos ORDER BY id DESC";
$resultado = $conexion->query($consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda online</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header>
    <h1><img src="img/logo.jpg" alt="hogardehuellitas" class="logo" style="height:55px"></h1>
    <nav class="menu">
        <a href="index.php">Inicio</a>
      
        <a href="pages/adopcion.php">Adopción</a>
        <a href="pages/turnos.php">Turnos</a>
    </nav>
</header>

<div class="contenedor">
    <section class="hero">
        <div class="hero-text">
            <h1>Productos disponibles</h1>
            <p>Todo para tu mejor amigo en un solo lugar</p>
        </div>
    </section>

    <div class="grid productos">
        <?php if ($resultado->num_rows > 0): ?>
            <?php while($fila = $resultado->fetch_assoc()): ?>
                <div class="productos-card">
                    <img src="img/<?php echo $fila['imagen']; ?>" alt="<?php echo $fila['nombre']; ?>">
                    <h3><?php echo $fila['nombre']; ?></h3>
                    <p><strong>Precio:</strong> $<?php echo $fila['precio']; ?></p>
                    <a href="comprar.php?id=<?php echo $fila['id']; ?>" class="btn-secundario">Comprar</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; width:100%; opacity:0.6;">No hay productos disponibles por el momento.</p>
        <?php endif; ?>
    </div>

</div>
<section class="contacto" id="contacto">
    <h2>Contacto</h2>
    <p>Email: hogardehuellitas@gmail.com</p>
    <p>Teléfono: 4274-4718</p>
    <p>Dirección: Ruta 16, 4589</p>
</section>
</body>
</html>
