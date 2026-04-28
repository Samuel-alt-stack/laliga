<?php
require_once "conexion.php";
requireLogin();

$equipoId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$titulo = "Todos los jugadores";

if ($equipoId) {
    $consultaEquipo = $con->prepare("SELECT nombre FROM equipos WHERE id = ?");
    $consultaEquipo->bind_param("i", $equipoId);
    $consultaEquipo->execute();
    $equipo = $consultaEquipo->get_result()->fetch_assoc();
    $consultaEquipo->close();

    if ($equipo) {
        $titulo = "Jugadores de " . $equipo["nombre"];
    }

    $consulta = $con->prepare("SELECT nombre, posicion, imagen FROM jugadores WHERE equipo_id = ? ORDER BY nombre");
    $consulta->bind_param("i", $equipoId);
    $consulta->execute();
    $resultado = $consulta->get_result();
} else {
    $resultado = $con->query("SELECT nombre, posicion, imagen FROM jugadores ORDER BY nombre");
    $consulta = null;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jugadores</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php require_once "header2.php"; ?>

    <div class="container mt-4">
        <h1 class="mb-4 text-center"><?php echo h($titulo); ?></h1>
    </div>

    <div class="grid-container">
        <?php if ($resultado->num_rows > 0): ?>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
                <?php $imagen = trim((string) $fila["imagen"]) !== "" ? $fila["imagen"] : "unknow.webp"; ?>
                <div class="tarjeta-equipo">
                    <div class="escudo">
                        <img src="img/<?php echo h($imagen); ?>" alt="<?php echo h($fila["nombre"]); ?>">
                    </div>
                    <div class="equipo link_logo"><?php echo h($fila["nombre"]); ?></div>
                    <div class="posicion link_logo"><?php echo h($fila["posicion"]); ?></div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center mt-4">No se encontraron jugadores.</p>
        <?php endif; ?>
    </div>

    <?php require_once "footer.php"; ?>
</body>

</html>
