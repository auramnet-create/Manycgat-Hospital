<?php
require_once 'functions.php';

// Leer el JSON que envía ManyChat (Body)
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

[cite_start]// Endpoint POST [cite: 83]
$endpoint = '/whatsapp/agenda';

[cite_start]// Datos esperados por la API [cite: 85]
// Aseguramos que el ID sea entero como pide la documentación
if(isset($input['estudio_id'])) {
    $input['estudio_id'] = (int)$input['estudio_id'];
}

$apiResult = callApi($endpoint, 'POST', $input);

if ($apiResult['code'] === 200) {
    [cite_start]// La respuesta exitosa trae el folio [cite: 89]
    $respuesta = $apiResult['response'];
    
    // Devolvemos JSON para que ManyChat mapee $.folio a una variable
    jsonResponse([
        "status" => "success",
        "folio" => $respuesta['folio'],
        "mensaje" => "Cita creada con éxito"
    ]);

} else {
    // Error
    jsonResponse([
        "status" => "error",
        "message" => "No se pudo agendar. Verifica los datos.",
        "debug" => $apiResult['response']
    ]);
}
?>