<?php
require_once "conexion.php";

if (isUserLoggedIn()) {
    redirectTo("index.php");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $plan = trim($_POST["plan"] ?? "gratis");
    $equipoId = filter_input(INPUT_POST, "equipo_favorito", FILTER_VALIDATE_INT);

    $planesValidos = ["gratis", "5", "10"];

    if ($email === "" || $password === "") {
        $error = "Debes completar todos los campos.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El email no es valido.";
    } elseif (!in_array($plan, $planesValidos, true)) {
        $error = "El plan seleccionado no es valido.";
    } elseif ($equipoId === false || $equipoId === null) {
        $error = "Debes elegir un equipo favorito.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO usuarios (email, password, plan, equipo_favorito_id)
                    VALUES (?, ?, ?, ?)";
            $consulta = $con->prepare($sql);
            $consulta->bind_param("sssi", $email, $hash, $plan, $equipoId);
            $consulta->execute();
            $consulta->close();

            $_SESSION["usuario"] = $email;
            $con->close();
            redirectTo("index.php");
        } catch (mysqli_sql_exception $exception) {
            if ((int) $exception->getCode() === 1062) {
                $error = "Ese email ya esta registrado.";
            } else {
                $error = "No se pudo completar el registro.";
            }
        }
    }
}

$sqlEquipos = "SELECT id, nombre FROM equipos ORDER BY nombre";
$resultado = $con->query($sqlEquipos);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php require_once "header2.php"; ?>

    <section class="auth-section">
        <div class="auth-card">
            <img src="img/logoheader.png" alt="Logo" class="logo2">
            <h1 class="auth-title">Registro</h1>

            <?php if ($error !== ""): ?>
                <p style="color:red;"><?php echo h($error); ?></p>
            <?php endif; ?>

            <form class="auth-form" action="registro.php" method="post">
                <input type="email" name="email" placeholder="Email" autocomplete="email" required>
                <input type="password" name="password" placeholder="Password" autocomplete="new-password" required>
                <select name="plan" required>
                    <option value="gratis">Plan Gratis</option>
                    <option value="5">Plan 5EUR</option>
                    <option value="10">Plan 10EUR</option>
                </select>
                <select name="equipo_favorito" required>
                    <option value="">-- Elige tu equipo --</option>
                    <?php while ($fila = $resultado->fetch_assoc()): ?>
                        <option value="<?php echo (int) $fila["id"]; ?>"><?php echo h($fila["nombre"]); ?></option>
                    <?php endwhile; ?>
                </select>
                <input type="submit" value="Registrarse">
                <p>Ya estas registrado? <a href="login.php">Inicia sesion</a></p>
            </form>
        </div>
    </section>

    <?php require_once "footer.php"; ?>
</body>

</html>
