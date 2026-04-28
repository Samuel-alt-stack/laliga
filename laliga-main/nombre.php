<?php
require_once "conexion.php";

$jugadorId = filter_input(INPUT_POST, "jugador_id", FILTER_VALIDATE_INT);
$jugador = null;

if ($jugadorId) {
    $stmt = $con->prepare("SELECT nombre, nacionalidad, posicion FROM jugadores WHERE id = ?");
    $stmt->bind_param("i", $jugadorId);
    $stmt->execute();
    $jugador = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jugador</title>
</head>

<body>
    <?php if ($jugador): ?>
        <h1><?php echo h($jugador["nombre"]); ?></h1>
        <p>Nacionalidad: <?php echo h($jugador["nacionalidad"]); ?></p>
        <p>Posicion: <?php echo h($jugador["posicion"]); ?></p>
    <?php else: ?>
        <p>No se encontro el jugador solicitado.</p>
    <?php endif; ?>
</body>

</html>
