<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Números Ascendentes y Descendentes</title>
</head>
<body>
    <?php 
    require "menu.php"; 
    require_once "funciones_log.php";
    ?>
    <h1>Imprimir Números</h1>
    <form method="POST" action="">
        <label>Introduce un número límite (mínimo 1):</label>
        <input type="number" name="numero_limite" required>
        <button type="submit">Mostrar Números</button>
    </form>
    <hr>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numeroLimite = $_POST["numero_limite"];
        escribirLog("Lista de Números", "Número límite introducido: $numeroLimite");
        try {
            if ($numeroLimite < 1) {
                throw new Exception("Debes introducir un número mayor o igual a 1.");
            }
            echo "<h3>Orden ascendente (del 1 al $numeroLimite):</h3>";
            for ($contador = 1; $contador <= $numeroLimite; $contador++) {
                echo $contador . " ";
            }
            echo "<h3>Orden descendente (del $numeroLimite al 1):</h3>";
            for ($contador = $numeroLimite; $contador >= 1; $contador--) {
                echo $contador . " ";
            }
        } catch (Exception $error) {
            echo "<p><strong>Error: " . $error->getMessage() . "</strong></p>";
        }
    }
    ?>
</body>
</html>
