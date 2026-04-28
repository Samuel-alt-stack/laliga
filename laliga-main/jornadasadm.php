<?php
require_once "conexion.php";
requireLogin();

$equipoId = filter_input(INPUT_POST, "equipos", FILTER_VALIDATE_INT);
$jugadores = [];

$resultadoEquipos = $con->query("SELECT id, nombre FROM equipos ORDER BY nombre");

if ($equipoId) {
    $stmt = $con->prepare("SELECT id, nombre FROM jugadores WHERE equipo_id = ? ORDER BY nombre");
    $stmt->bind_param("i", $equipoId);
    $stmt->execute();
    $resultadoJugadores = $stmt->get_result();

    while ($fila = $resultadoJugadores->fetch_assoc()) {
        $jugadores[] = $fila;
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jornadas</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php require_once "header2.php"; ?>

    <div class="container mt-4">
        <form method="post" class="d-flex gap-3 flex-wrap align-items-center">
            <select name="equipos" onchange="this.form.submit()" class="form-select" style="max-width: 280px;">
                <option value="">Equipos</option>
                <?php while ($fila = $resultadoEquipos->fetch_assoc()): ?>
                    <option value="<?php echo (int) $fila["id"]; ?>" <?php echo $equipoId === (int) $fila["id"] ? "selected" : ""; ?>>
                        <?php echo h($fila["nombre"]); ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <select name="jugadores" class="form-select" style="max-width: 280px;">
                <option value="">Jugadores</option>
                <?php foreach ($jugadores as $jugador): ?>
                    <option value="<?php echo (int) $jugador["id"]; ?>">
                        <?php echo h($jugador["nombre"]); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <?php require_once "footer.php"; ?>
</body>

</html>
