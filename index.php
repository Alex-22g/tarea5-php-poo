<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
</head>
<body>
    <?php 
    require "menu.php"; 
    require_once "funciones_log.php";
    escribirLog("Visita página", "El usuario ha entrado en Inicio");
    ?>
    <h1>Aplicación Web en Pareja</h1>
    <p>Selecciona una opción del menú superior para comenzar.</p>
</body>
</html>
