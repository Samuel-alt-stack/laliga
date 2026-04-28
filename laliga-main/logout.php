<?php
require_once "app.php";

$_SESSION = [];
session_destroy();

redirectTo("index.php");
?>
