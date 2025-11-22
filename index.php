<?php
require_once "config/database.php";

$controller = $_GET["controller"] ?? "Usuario";
$action     = $_GET["action"]     ?? "inicio";

$controller = $controller . "Controller";
require_once "controllers/$controller.php";

$obj = new $controller();
$obj->$action();
?>
