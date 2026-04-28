<?php
require_once "conexion.php";

$resultadoJugadores = $con->query("SELECT id FROM jugadores ORDER BY id ASC");
$actualizarGoles = $con->prepare("UPDATE jugadores SET goles = ? WHERE id = ?");

$jugadoresActualizados = 0;
$jugadoresEnCero = 0;

while ($jugador = $resultadoJugadores->fetch_assoc()) {
    $jugadorId = (int) $jugador["id"];
    $goles = rand(0, 10);

    $actualizarGoles->bind_param("ii", $goles, $jugadorId);
    $actualizarGoles->execute();

    $jugadoresActualizados++;

    if ($goles === 0) {
        $jugadoresEnCero++;
    }
}

$actualizarGoles->close();
$con->close();

header("Content-Type: text/plain; charset=UTF-8");
echo "Resumen de relleno de goles\n";
echo "==========================\n";
echo "Jugadores actualizados: " . $jugadoresActualizados . "\n";
echo "Jugadores con 0 goles: " . $jugadoresEnCero . "\n";
?>
