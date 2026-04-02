<?php

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$mensaje = $_POST['mensaje'];

$destino = "jotaanchayhuadaniel@gmail.com";
$asunto = "Mensaje desde tu portafolio";

$contenido = "Nombre: " . $nombre . "\n";
$contenido .= "Email: " . $email . "\n";
$contenido .= "Mensaje: " . $mensaje . "\n";

mail($destino, $asunto, $contenido);

header("Location: index.html");

?>