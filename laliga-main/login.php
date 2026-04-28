<?php
require_once "conexion.php";

if (isUserLoggedIn()) {
    redirectTo("index.php");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($email === "" || $password === "") {
        $error = "Todos los campos son obligatorios.";
    } else {
        $sql = "SELECT id, password FROM usuarios WHERE email = ?";
        $consulta = $con->prepare($sql);
        $consulta->bind_param("s", $email);
        $consulta->execute();
        $resultado = $consulta->get_result();

        if ($resultado->num_rows === 1) {
            $dato = $resultado->fetch_assoc();
            $passwordGuardado = (string) $dato["password"];
            $passwordValido = password_verify($password, $passwordGuardado) || hash_equals($passwordGuardado, $password);

            if ($passwordValido) {
                if (!password_get_info($passwordGuardado)["algo"]) {
                    $nuevoHash = password_hash($password, PASSWORD_DEFAULT);
                    $actualizar = $con->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
                    $actualizar->bind_param("si", $nuevoHash, $dato["id"]);
                    $actualizar->execute();
                    $actualizar->close();
                }

                $_SESSION["usuario"] = $email;
                $consulta->close();
                $con->close();
                redirectTo("index.php");
            }
        }

        $error = "El usuario no existe o la contrasena es incorrecta.";
        $consulta->close();
    }

    $con->close();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php require_once "header2.php"; ?>

    <section class="auth-section">
        <div class="auth-card">
            <img src="img/logoheader.png" alt="Logo" class="logo2">
            <h1 class="auth-title">Iniciar sesion</h1>

            <?php if ($error !== ""): ?>
                <p style="color:red;"><?php echo h($error); ?></p>
            <?php endif; ?>

            <form class="auth-form" action="login.php" method="post">
                <input type="email" name="email" placeholder="Email" autocomplete="email" required>
                <input type="password" name="password" placeholder="Password" autocomplete="current-password" required>
                <input type="submit" value="Entrar">
                <p>No estas registrado? <a href="registro.php">Registrate</a></p>
            </form>
        </div>
    </section>

    <?php require_once "footer.php"; ?>
</body>

</html>
