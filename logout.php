<?php
session_start();
require_once "funciones_log.php";

if (isset($_SESSION["usuario_conectado"])) {
    $usuarioSaliente = $_SESSION["usuario_conectado"];
    escribirLog("Cerrar sesión", "El usuario $usuarioSaliente cerró su sesión");
}

session_unset();
session_destroy();
header("Location: index.php");
exit();
?>
