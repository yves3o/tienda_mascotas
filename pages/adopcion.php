<?php
include '../conexion.php';

$consulta = "SELECT * FROM mascotas WHERE estado='disponible' ORDER BY id DESC";
$resultado = $conexion->query($consulta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mascotas para Adoptar</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1><img src="../img/logo.jpg" alt="hogardehuellitas" class="logo" style="height:55px"></h1>
    <nav class="menu">
        <a href="../index.php">Inicio</a>
        <a href="../productos.php">Tienda</a>
        <a href="turnos.php">Turnos</a>
       
    </nav>
</header>

<div class="contenedor">

    <section class="hero">
        <div class="hero-text">
            <h1>Mascotas en adopción <3</h1>
            <p>Encontrá acá a tu nuevo compañero de vida</p>
        </div>
    </section>

<div class="grid adopcion">
<?php
if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
?>
    <div class="adopt-card">

        <div class="adopt-main">
            <img src="../img/<?php echo $fila['imagen']; ?>" alt="<?php echo $fila['nombre']; ?>">
            <h3><?php echo $fila['nombre']; ?></h3>
            <p><strong>Estado:</strong> <?php echo $fila['estado']; ?></p>
        </div>

        <div class="adopt-info">
            <p><strong>Tipo:</strong> <?php echo $fila['tipo']; ?></p>
            <p><strong>Raza:</strong> <?php echo $fila['raza']; ?></p>
            <p><strong>Sexo:</strong> <?php echo $fila['sexo']; ?></p>
            <p><strong>Tamaño:</strong> <?php echo $fila['tamaño']; ?></p>
            <p><strong>Edad:</strong> <?php echo $fila['edad']; ?> años</p>
            <p><strong>Personalidad:</strong> <?php echo $fila['personalidad']; ?></p>
            <p><strong>Descripción:</strong> <?php echo $fila['descripcion']; ?></p>
            <a href="solicitud_adopcion.php?id=<?php echo $fila['id']; ?>" class="btn-secundario">Solicitar adopción</a>
        </div>
    </div>
<?php
    }
} else {
    echo "<p style='text-align:center; width:100%; opacity:0.6;'>No hay mascotas disponibles por el momento.</p>";
}
?>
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
