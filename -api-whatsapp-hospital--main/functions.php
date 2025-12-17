<?php
// functions.php
require_once 'config.php';

function callApi($endpoint, $method = 'GET', $data = null) {
    $curl = curl_init();
    
    // Concatenamos URL base con el endpoint
    $url = API_BASE_URL . $endpoint;

    $headers = [
        'Authorization: Bearer ' . HOSPITAL_TOKEN, 
        'Content-Type: application/json'
    ];

    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);

    // --- SOLUCIÓN PARA EL ERROR CÓDIGO 0 (WAMP/LOCALHOST) ---
    // Esto le dice a PHP: "Confía en el sitio aunque no tengas el certificado instalado"
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    // -------------------------------------------------------

    if ($data && ($method == 'POST' || $method == 'PUT')) {
        curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $curlError = curl_error($curl); // Capturamos el error de texto real
    
    curl_close($curl);

    // Si hubo error de conexión (Código 0), devolvemos el mensaje de error técnico
    if ($httpCode === 0) {
        return [
            'code' => 0,
            'response' => "Error cURL: " . $curlError
        ];
    }

    return [
        'code' => $httpCode,
        'response' => json_decode($response, true)
    ];
}

// Función para responder JSON a ManyChat
function jsonResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>