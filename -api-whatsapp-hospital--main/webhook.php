<?php
require_once 'hospital_api.php';
require_once 'manychat_api.php';

// Leer webhook ManyChat
$data = json_decode(file_get_contents('php://input'), true);

// Validación básica
if (!isset($data['subscriber']['id'])) {
    exit;
}

$subscriberId = $data['subscriber']['id'];

// Campo personalizado actualizado
$customFields = $data['subscriber']['custom_fields'] ?? [];

$tipoEstudio = null;

foreach ($customFields as $field) {
    if ($field['name'] === 'estudio a agendar') {
        // Ejemplo: RX o LAB
        $tipoEstudio = strtolower($field['value']);
    }
}

if (!$tipoEstudio) {
    exit;
}

// Obtener estudios
$estudios = obtenerEstudios($tipoEstudio);

// Construir mensaje en TEXTO
$mensaje = "📋 *Estudios disponibles:*\n\n";

$contador = 1;
foreach ($estudios as $estudio) {
    $mensaje .= $contador . ". " . $estudio['descripcion'] . "\n";
    $contador++;
}

$mensaje .= "\n✍️ Responde escribiendo el nombre exacto del estudio que deseas agendar.";

// Enviar mensaje
enviarMensajeManyChat($subscriberId, $mensaje);
