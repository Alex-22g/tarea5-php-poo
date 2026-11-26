<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<nav>
    <a href="index.php">Inicio</a> | 
    <a href="calculadora_normal.php">Calculadora Básica</a> | 
    <a href="calculadora_cientifica.php">Calculadora Científica</a> | 
    <a href="edad.php">Comprobar Edad</a> | 
    <a href="bucles.php">Lista de Números</a>

    <?php if (isset($_SESSION["usuario_conectado"])) { ?>
        | <a href="cambiar_password.php">Cambiar Contraseña</a>
        <?php if ($_SESSION["usuario_conectado"] == "Admin") { ?>
            | <a href="ver_log.php">Ver Log</a>
        <?php } ?>
        | <a href="logout.php">Cerrar Sesión</a>
        <strong>(Usuario: <?php echo $_SESSION["usuario_conectado"]; ?>)</strong>
    <?php } else { ?>
        | <a href="login.php">Iniciar Sesión</a>
        <strong>(Usuario: Invitado)</strong>
    <?php } ?>
</nav>
<hr>