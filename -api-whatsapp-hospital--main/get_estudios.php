<?php
require_once 'functions.php';

// Recibir parámetro tipo: 'lab' o 'rx' desde la URL de ManyChat (ej: ...?tipo=lab)
// Si no se especifica, asumimos 'lab' como predeterminado o enviamos error
$tipo = $_GET['tipo'] ?? null;

if (!$tipo || ($tipo !== 'lab' && $tipo !== 'rx')) {
    // Manejo de error si no se recibe un tipo válido
    jsonResponse([
        "version" => "v2",
        "content" => [
            "messages" => [
                ["type" => "text", "text" => "Error: No se ha especificado un tipo de estudio válido (Lab o Rx). Por favor, regresa al menú principal."]
            ]
        ]
    ]);
    exit;
}

// Seleccionar endpoint según el parámetro recibido [cite: 56, 67]
$endpoint = ($tipo === 'rx') ? 'api/whatsapp/rx/top' : 'api/whatsapp/lab/top';

$apiResult = callApi($endpoint, 'GET');

if ($apiResult['code'] === 200) {
    // ... (El resto de la lógica para mapear los estudios a tarjetas sigue igual)
    $estudios = $apiResult['response'];
    $cards = [];

    // Tomamos los primeros 10 para no saturar
    foreach (array_slice($estudios, 0, 10) as $estudio) {
        $id = $estudio['id'];
        $nombre = substr($estudio['descripcion'], 0, 80); // Título corto [cite: 63, 70]
        $duracion = "Duración: " . $estudio['duracion']; 

        // Estructura de Tarjeta ManyChat
        $cards[] = [
            "title" => $nombre,
            "subtitle" => $duracion,
            "buttons" => [
                [
                    "type" => "flow",
                    "caption" => "Seleccionar",
                    "actions" => [
                        [
                            "action" => "set_field_value",
                            "field_name" => "estudio_id_seleccionado",
                            "value" => $id
                        ],
                        [
                            "action" => "set_field_value",
                            "field_name" => "estudio_nombre_seleccionado",
                            "value" => $nombre
                        ]
                    ]
                ]
            ]
        ];
    }
    
    // Respuesta Formato ManyChat v2
    jsonResponse([
        "version" => "v2",
        "content" => [
            "messages" => [
                [
                    "type" => "cards",
                    "elements" => $cards,
                    "image_aspect_ratio" => "horizontal"
                ]
            ]
        ]
    ]);

} else {
    // ... (Manejo de error de conexión a la API)
    $errorReal = json_encode($apiResult['response']);
    $codigo = $apiResult['code'];
    
    jsonResponse([
        "version" => "v2",
        "content" => [
            "messages" => [
                ["type" => "text", "text" => "FALLO TÉCNICO al listar estudios. Código: $codigo | Respuesta: $errorReal"]
            ]
        ]
    ]);
}
?>