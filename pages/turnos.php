<?php include("../conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Turnos</title>
<link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<div class="contenedor">

  <section class="tarjeta-hero">
    <h1>Solicitá un turno para visitar nuestro refugio, o contribuí con la esterilización responsable através de 
      campañas de castración gratuitas en las manos de nuestros mejores profesionales :)
    </h1>
  </section>
  <section class="tarjeta">
    <form action="guardar_turno.php" method="POST" class="formulario">
      <label>Nombre</label>
      <input name="nombre" required>

      <label>Teléfono</label>
      <input name="telefono">

      <label>Tipo de turno</label>
      <select name="tipo" required>
        <option value="Visita">Visita al refugio</option>
        <option value="Castracion">Castración gratuita</option>
      </select>

      <label>Fecha</label>
      <input type="date" name="fecha" required>

      <label>Hora (opcional)</label>
      <input type="time" name="hora">
      <button type="submit" class="btn-secundario">Solicitar un turno</a>
    </form>
  </section>

</div>

</body>
</html>
