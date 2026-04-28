<?php
require_once "app.php";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

defined("DB_HOST") || define("DB_HOST", getenv("DB_HOST") ?: "localhost");
defined("DB_USER") || define("DB_USER", getenv("DB_USER") ?: "root");
defined("DB_PASS") || define("DB_PASS", getenv("DB_PASS") ?: "");
defined("DB_NAME") || define("DB_NAME", getenv("DB_NAME") ?: "laliga");

try {
    $con = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $con->set_charset("utf8mb4");
} catch (mysqli_sql_exception $exception) {
    http_response_code(500);
    exit("Error de conexion con la base de datos: " . h($exception->getMessage()));
}
?>
