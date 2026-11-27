<?php
function escribirLog($accionRealizada, $datosIntroducidos) {
    $fechaActual = date("Y-m-d H:i:s");

    if (isset($_SESSION["usuario_conectado"])) {
        $nombreUsuario = $_SESSION["usuario_conectado"];
    } else {
        $nombreUsuario = "Invitado";
    }

    $lineaRegistro = "[$fechaActual] Usuario: $nombreUsuario | Acción: $accionRealizada | Datos: $datosIntroducidos" . PHP_EOL;

    file_put_contents("actividad.log", $lineaRegistro, FILE_APPEND);
}
?>
