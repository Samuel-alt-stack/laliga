<?php
require_once "conexion.php";
requireLogin();

$resultado = $con->query("SELECT id, nombre, escudo FROM equipos ORDER BY nombre");
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipos</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php require_once "header2.php"; ?>

    <div class="grid-container">
        <?php if ($resultado->num_rows > 0): ?>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
                <a class="aa" href="jugadores.php?id=<?php echo (int) $fila["id"]; ?>">
                    <div class="tarjeta-equipo">
                        <div class="escudo">
                            <img src="img/<?php echo h($fila["escudo"]); ?>" alt="Logo <?php echo h($fila["nombre"]); ?>">
                        </div>
                        <div class="equipo link_logo"><?php echo h($fila["nombre"]); ?></div>
                    </div>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center mt-4">No hay equipos disponibles.</p>
        <?php endif; ?>
    </div>

    <?php require_once "footer.php"; ?>
</body>

</html>
