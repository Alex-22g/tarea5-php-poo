<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
</head>
<body>
    <?php 
    require "menu.php"; 
    require_once "funciones_log.php";
    ?>
    <h1>Iniciar Sesión</h1>
    <form method="POST" action="">
        <label>Usuario:</label>
        <input type="text" name="nombre_usuario" required>
        <br><br>
        <label>Contraseña:</label>
        <input type="password" name="clave_usuario" required>
        <br><br>
        <button type="submit">Entrar</button>
    </form>
    <hr>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $usuarioFormulario = trim($_POST["nombre_usuario"]);
        $claveFormulario = trim($_POST["clave_usuario"]);
        $accesoCorrecto = false;
        $lineasUsuarios = file("usuarios.txt");
        foreach ($lineasUsuarios as $linea) {
            $datos = explode(":", trim($linea));
            $usuarioFichero = $datos[0];
            $claveFichero = $datos[1];
            if ($usuarioFormulario == $usuarioFichero && $claveFormulario == $claveFichero) {
                $accesoCorrecto = true;
                break;
            }
        }
        if ($accesoCorrecto == true) {
            $_SESSION["usuario_conectado"] = $usuarioFormulario;
            escribirLog("Login correcto", "Usuario $usuarioFormulario inició sesión");
            header("Location: index.php");
            exit();
        } else {
            escribirLog("Login fallido", "Intento con usuario: $usuarioFormulario");
            echo "<p><strong>Usuario o contraseña incorrectos.</strong></p>";
        }
    }
    ?>
</body>
</html>
