<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña</title>
</head>
<body>
    <?php 
    require "menu.php"; 
    require_once "funciones_log.php";
    if (!isset($_SESSION["usuario_conectado"])) {
        echo "<p>Debes iniciar sesión para cambiar tu contraseña.</p>";
        echo "</body></html>";
        exit();
    }
    ?>
    <h1>Cambiar Contraseña</h1>
    <form method="POST" action="">
        <label>Contraseña actual:</label>
        <input type="password" name="clave_actual" required>
        <br><br>
        <label>Nueva contraseña:</label>
        <input type="password" name="clave_nueva" required>
        <br><br>
        <button type="submit">Actualizar Contraseña</button>
    </form>
    <hr>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $usuarioActual = $_SESSION["usuario_conectado"];
        $claveActual = trim($_POST["clave_actual"]);
        $claveNueva = trim($_POST["clave_nueva"]);
        $lineasUsuarios = file("usuarios.txt");
        $nuevasLineas = [];
        $cambioRealizado = false;
        foreach ($lineasUsuarios as $linea) {
            $datos = explode(":", trim($linea));
            $usuarioFichero = $datos[0];
            $claveFichero = $datos[1];
            if ($usuarioFichero == $usuarioActual && $claveFichero == $claveActual) {
                $nuevasLineas[] = $usuarioFichero . ":" . $claveNueva . PHP_EOL;
                $cambioRealizado = true;
            } else {
                $nuevasLineas[] = trim($linea) . PHP_EOL;
            }
        }
        if ($cambioRealizado == true) {
            file_put_contents("usuarios.txt", $nuevasLineas);
            escribirLog("Cambio de contraseña", "El usuario $usuarioActual cambió su clave");
            echo "<p><strong>Contraseña actualizada correctamente.</strong></p>";
        } else {
            escribirLog("Error cambio de contraseña", "Clave actual incorrecta para $usuarioActual");
            echo "<p><strong>La contraseña actual no es correcta.</strong></p>";
        }
    }
    ?>
</body>
</html>
