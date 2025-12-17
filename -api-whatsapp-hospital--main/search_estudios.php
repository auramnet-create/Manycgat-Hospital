<?php
require_once 'hospitalClient.php';

// 1️⃣ Texto que escribe el usuario en ManyChat
$search = strtolower(trim($_GET['description'] ?? ''));

if ($search === '') {
    echo "✍️ Escribe el nombre del estudio que deseas agendar.";
    exit;
}

// 2️⃣ Consultar estudios RX (puedes cambiar a lab/top)
$studies = callHospitalAPI('/whatsapp/rx/top');

if (!$studies || !is_array($studies)) {
    echo "⚠️ No fue posible consultar los estudios en este momento.";
    exit;
}

// 3️⃣ Filtrar estudios por texto
$matches = [];

foreach ($studies as $study) {
    if (isset($study['descripcion']) &&
        strpos(strtolower($study['descripcion']), $search) !== false) {
        $matches[] = $study['descripcion'];
    }
}

// 4️⃣ Respuesta TEXTO PLANO (ManyChat friendly)
if (count($matches) === 0) {
    echo "❌ No encontramos estudios relacionados con \"$search\".\nIntenta con otra palabra.";
    exit;
}

$message = "✅ Estudios disponibles encontrados:\n\n";

foreach ($matches as $i => $desc) {
    $message .= ($i + 1) . ". " . $desc . "\n";
}

$message .= "\n✍️ Escribe EXACTAMENTE el nombre del estudio que deseas agendar.";

echo $message;
