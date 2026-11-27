<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Actividad (Log)</title>
</head>
<body>
    <?php 
    require "menu.php"; 
    require_once "funciones_log.php";

    if (!isset($_SESSION["usuario_conectado"]) || $_SESSION["usuario_conectado"] != "Admin") {
        escribirLog("Acceso denegado", "Intento de entrar a ver_log.php sin ser Admin");
        echo "<h1>Acceso Denegado</h1>";
        echo "<p>Esta página solo está disponible para el usuario Admin.</p>";
        echo "</body></html>";
        exit();
    }

    escribirLog("Consulta de log", "El usuario Admin ha visualizado el registro de actividad");
    ?>

    <h1>Registro de Actividad del Sistema</h1>
    
    <?php
    if (file_exists("actividad.log")) {
        $registros = file("actividad.log");
        echo "<ul>";
        foreach ($registros as $linea) {
            echo "<li>" . htmlspecialchars($linea) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Todavía no hay registros en el log.</p>";
    }
    ?>
</body>
</html>
