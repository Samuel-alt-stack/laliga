<?php
require_once "conexion.php";

$resultado = $con->query("SELECT id, nombre FROM jugadores ORDER BY nombre");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleccionar jugador</title>
</head>

<body>
    <form method="post" action="nombre.php">
        <input type="hidden" name="sexo" id="sexo" value="">
        <select name="jugador_id" required>
            <option value="">Escoge un jugador</option>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
                <option value="<?php echo (int) $fila["id"]; ?>"><?php echo h($fila["nombre"]); ?></option>
            <?php endwhile; ?>
        </select>

        <div class="equipos">
            <img id="hombre" src="./img/AtleticClub.png" alt="Atletic Club" height="250">
            <img id="mujer" src="./img/Barcelona.png" alt="Barcelona" height="250">
        </div>

        <input type="submit" value="Ver jugador">
    </form>
    <script src="js/select.js"></script>
</body>

</html>
