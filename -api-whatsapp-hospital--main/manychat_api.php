<?php
require_once 'config.php';
require_once 'helpers.php';

function enviarMensajeManyChat($subscriberId, $mensaje)
{
    $body = [
        "subscriber_id" => $subscriberId,
        "text" => $mensaje
    ];

    return httpRequest(MANYCHAT_API, 'POST', [
        'Authorization: Bearer ' . MANYCHAT_TOKEN,
        'Content-Type: application/json'
    ], $body);
}
