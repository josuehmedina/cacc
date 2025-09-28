<?php
    $to = "9612594708@sms.telcel.com"; // Cambia esto por el dominio del operador
    $subject = "";
    $message = "Hola, este es un SMS desde PHP";
    $headers = "From: josuehmedina@gmail.com";
    
    mail($to, $subject, $message, $headers);
?>    