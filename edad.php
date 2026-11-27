<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobar Mayoría de Edad</title>
</head>
<body>
    <?php 
    require "menu.php"; 
    require_once "funciones_log.php";
    ?>
    <h1>Comprobación de Edad</h1>
    <form method="POST" action="">
        <label>Introduce tu edad:</label>
        <input type="number" name="edad_usuario" required>
        <button type="submit">Comprobar</button>
    </form>
    <hr>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $edadUsuario = $_POST["edad_usuario"];
        escribirLog("Comprobar Edad", "Edad introducida: $edadUsuario");
        try {
            if ($edadUsuario < 0) {
                throw new Exception("La edad no puede ser un número negativo.");
            }
            if ($edadUsuario >= 18) {
                echo "<p>Con <strong>$edadUsuario años</strong> eres mayor de edad.</p>";
            } else {
                echo "<p>Con <strong>$edadUsuario años</strong> eres menor de edad.</p>";
            }
        } catch (Exception $error) {
            echo "<p><strong>Error: " . $error->getMessage() . "</strong></p>";
        }
    }
    ?>
</body>
</html>
