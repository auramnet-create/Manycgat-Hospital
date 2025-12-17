<?php
require_once 'functions.php';

$idEstudio = $_GET['id_estudio'] ?? null;

if (!$idEstudio) {
    jsonResponse(["version" => "v2", "content" => ["messages" => [["type" => "text", "text" => "Error: No se seleccionó estudio."]]]]);
}

[cite_start]// Endpoint: api/whatsapp/rx/agenda/disponible/{Id_estudio} [cite: 74]
$endpoint = "/whatsapp/rx/agenda/disponible/" . $idEstudio;
$apiResult = callApi($endpoint, 'GET');

if ($apiResult['code'] === 200) {
    $fechas = $apiResult['response'];
    $buttons = [];

    // Crear lista de botones (Quick Replies o Texto con botones)
    // Usaremos Galerías para mostrar fecha y hora claramente
    $cards = [];

    foreach (array_slice($fechas, 0, 9) as $fechaObj) {
        $fechaRaw = $fechaObj['fecha_hora']; [cite_start]// Formato YYYY-MM-DD HH:mm:ss [cite: 78]
        
        // Formatear para que se vea bonito al humano
        $fechaHumana = date("d/M/Y h:i A", strtotime($fechaRaw));

        $cards[] = [
            "title" => "Fecha Disponible",
            "subtitle" => $fechaHumana,
            "buttons" => [
                [
                    "type" => "flow",
                    "caption" => "Elegir esta fecha",
                    "actions" => [
                        [
                            "action" => "set_field_value",
                            "field_name" => "fecha_hora_cita", // Variable crucial para el POST
                            "value" => $fechaRaw // Guardamos el formato exacto que pide la API
                        ]
                    ]
                ]
            ]
        ];
    }

    jsonResponse([
        "version" => "v2",
        "content" => [
            "messages" => [
                [
                    "type" => "cards",
                    "elements" => $cards,
                    "image_aspect_ratio" => "square"
                ]
            ]
        ]
    ]);

} else {
    jsonResponse([
        "version" => "v2",
        "content" => [
            "messages" => [
                ["type" => "text", "text" => "No hay disponibilidad para este estudio actualmente."]
            ]
        ]
    ]);
}
?>