<?php
include '../conexion.php';

$mascota_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$mascota_nombre = '';
if ($mascota_id > 0) {
    $consulta = "SELECT nombre FROM mascotas WHERE id = $mascota_id";
    $resultado = $conexion->query($consulta);
    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();
        $mascota_nombre = $fila['nombre'];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitud de adopción</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<header>
    <h1><img src="../img/logo.jpg" alt="hogardehuellitas" class="logo" style="height:55px"></h1>
        <nav class="menu">
            <a href="../index.php">Inicio</a>
            <a href="../productos.php">Tienda</a>
            <a href="adopcion.php">Adopción</a>
            <a href="turnos.php">Turnos</a>
           
        </nav>
</header>

<div class="contenedor">

    <section class="tarjeta hero">
        <h1>Formulario de adopción<br></h1>
        <?php if ($mascota_nombre): ?>
            <p>Estás postulando para: <strong><?php echo $mascota_nombre; ?></strong></p>
        <?php else: ?>
            <p>Completa el formulario para solicitar la adopción de una mascota</p>
        <?php endif; ?>
        </section>

    <section class="tarjeta">
        <form action="guardar_solicitud.php" method="POST">

            <input type="hidden" name="id_mascota" value="<?php echo $mascota_id; ?>">

            <label>Nombre y Apellido:</label>
            <input type="text" name="nombre_apellido" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Teléfono:</label>
            <input type="text" name="telefono" required>

            <label>Dirección:</label>
            <input type="text" name="direccion" required>

            <label>Motivo de adopción:</label>
            <textarea name="motivo" rows="3" required></textarea>

            <label>Experiencia con animales:</label>
            <textarea name="experiencia_animales" rows="3" required></textarea>

            <label>Vive con:</label>
            <input type="text" name="vive_con" required>

            <label>Espacio disponible para la mascota:</label>
            <input type="text" name="espacio_disponible" required>

      
            <button type="submit" class="btn-secundario">Enviar solicitud</button>
        </form>
    </section>

</div>

</body>
</html>

