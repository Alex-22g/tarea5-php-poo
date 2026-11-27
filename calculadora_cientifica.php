<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Científica</title>
</head>
<body>
    <?php 
    require "menu.php"; 
    require_once "funciones_log.php";
    require_once "CalculadoraCientifica.php";
    ?>
    <h1>Calculadora Científica</h1>
    <form method="POST" action="">
        <label>Primer número (Base / Radicando):</label>
        <input type="number" step="any" name="numero_base" required>
        <br><br>
        <label>Segundo número (Exponente / Divisor):</label>
        <input type="number" step="any" name="numero_secundario" required>
        <br><br>
        <button type="submit">Calcular Todo</button>
    </form>
    <hr>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numeroBase = $_POST["numero_base"];
        $numeroSecundario = $_POST["numero_secundario"];
        escribirLog("Calculadora Científica", "Números introducidos: $numeroBase y $numeroSecundario");
        $calculadoraAvanzada = new CalculadoraCientifica();
        echo "<h3>Resultados Científicos:</h3>";
        echo "Suma: " . $calculadoraAvanzada->sumar($numeroBase, $numeroSecundario) . "<br>";
        echo "Resta: " . $calculadoraAvanzada->restar($numeroBase, $numeroSecundario) . "<br>";
        echo "Multiplicación: " . $calculadoraAvanzada->multiplicar($numeroBase, $numeroSecundario) . "<br>";
        try {
            echo "División: " . $calculadoraAvanzada->dividir($numeroBase, $numeroSecundario) . "<br>";
        } catch (Exception $error) {
            echo "División: <strong>Error - " . $error->getMessage() . "</strong><br>";
        }
        echo "Potencia ($numeroBase elevado a $numeroSecundario): " . $calculadoraAvanzada->potencia($numeroBase, $numeroSecundario) . "<br>";
        try {
            echo "Raíz cuadrada de $numeroBase: " . $calculadoraAvanzada->raizCuadrada($numeroBase) . "<br>";
        } catch (Exception $error) {
            echo "Raíz cuadrada: <strong>Error - " . $error->getMessage() . "</strong><br>";
        }
    }
    ?>
</body>
</html>
