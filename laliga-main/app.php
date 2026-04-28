<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isUserLoggedIn(): bool
{
    return isset($_SESSION["usuario"]) && $_SESSION["usuario"] !== "";
}

function redirectTo(string $location): void
{
    header("Location: " . $location);
    exit;
}

function requireLogin(): void
{
    if (!isUserLoggedIn()) {
        redirectTo("login.php");
    }
}

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
