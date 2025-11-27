<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    
    $id_mascota = isset($_POST['id_mascota']) ? (int)$_POST['id_mascota'] : 0;
    $nombre_apellido = $conexion->real_escape_string($_POST['nombre_apellido']);
    $email = $conexion->real_escape_string($_POST['email']);
    $telefono = $conexion->real_escape_string($_POST['telefono']);
    $direccion = $conexion->real_escape_string($_POST['direccion']);
    $motivo = $conexion->real_escape_string($_POST['motivo']);
    $experiencia_animales = $conexion->real_escape_string($_POST['experiencia_animales']);
    $vive_con = $conexion->real_escape_string($_POST['vive_con']);
    $espacio_disponible = $conexion->real_escape_string($_POST['espacio_disponible']);

    $estado = 'pendiente';
    $fecha_solicitud = date('Y-m-d H:i:s');

    $sql = "INSERT INTO adopciones 
            (id_mascota, nombre_apellido, email, telefono, direccion, motivo, experiencia_animales, vive_con, espacio_disponible, estado, fecha_solicitud)
            VALUES
            ($id_mascota, '$nombre_apellido', '$email', '$telefono', '$direccion', '$motivo', '$experiencia_animales', '$vive_con', '$espacio_disponible', '$estado', '$fecha_solicitud')";

    if ($conexion->query($sql) === TRUE) {
        $mensaje = "su solicitud de adopción se envió correctamente";
    } else {
        $mensaje = "error: " . $conexion->error;
    }
} else {
    $mensaje = "Acceso no permitido.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitud de adopcion</title>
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
    <section class="tarjeta hero">
        <h1>Resultado de la solicitud</h1>
        <p><?php echo $mensaje; ?></p>
        <a href="adopcion.php" class="btn-secundario">Volver al catálogo</a>
    </section>
</div>

</body>
</html>
