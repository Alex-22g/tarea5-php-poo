<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora Básica</title>
</head>
<body>
    <?php 
    require "menu.php"; 
    require_once "funciones_log.php";
    require_once "Calculadora.php";
    ?>
    <h1>Calculadora Básica</h1>
    <form method="POST" action="">
        <label>Primer número:</label>
        <input type="number" step="any" name="primer_numero" required>
        <br><br>
        <label>Segundo número:</label>
        <input type="number" step="any" name="segundo_numero" required>
        <br><br>
        <button type="submit">Calcular Operaciones</button>
    </form>
    <hr>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $primerNumero = $_POST["primer_numero"];
        $segundoNumero = $_POST["segundo_numero"];
        escribirLog("Calculadora Básica", "Números introducidos: $primerNumero y $segundoNumero");
        $miCalculadora = new Calculadora();
        echo "<h3>Resultados para $primerNumero y $segundoNumero:</h3>";
        echo "Suma: " . $miCalculadora->sumar($primerNumero, $segundoNumero) . "<br>";
        echo "Resta: " . $miCalculadora->restar($primerNumero, $segundoNumero) . "<br>";
        echo "Multiplicación: " . $miCalculadora->multiplicar($primerNumero, $segundoNumero) . "<br>";
        try {
            $resultadoDivision = $miCalculadora->dividir($primerNumero, $segundoNumero);
            echo "División: " . $resultadoDivision . "<br>";
        } catch (Exception $error) {
            echo "División: <strong>Error - " . $error->getMessage() . "</strong><br>";
        }
    }
    ?>
</body>
</html>
