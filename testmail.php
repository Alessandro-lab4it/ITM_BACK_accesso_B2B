<?php

$to      = 'michele.vicentini@lab4it.com';
//$to      = 'lucio.allegri@lab4it.com';

$subject = 'test';
$message = "test";
$headers = 'prenotazioni@viaggi.carrefour.it' . "\r\n" .
    'Reply-To: prenotazioni@viaggi.carrefour.it' . "\r\n" .
    'X-Mailer: PHP/' . phpversion();
//$headers = "";

mail($to, $subject, $message, $headers);
