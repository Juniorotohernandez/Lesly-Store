<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$uploadDir = __DIR__ . '/uploads/';
$dataFile  = __DIR__ . '/tienda_datos.json';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$action = $_GET['action'] ?? '';

if ($action === 'upload' && isset($_FILES['file'])) {
    $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
    $permitidas = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'mp4', 'webm', 'mov', 'mp3', 'ogg', 'wav', 'm4a'];
    if ($ext && !in_array($ext, $permitidas, true)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Tipo de archivo no permitido']);
        exit;
    }
    $safeName = uniqid('media_', true) . ($ext ? '.' . $ext : '');
    $dest = $uploadDir . $safeName;
    if (move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
        echo json_encode(['ok' => true, 'url' => 'uploads/' . $safeName]);
    } else {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => 'No se pudo guardar en uploads/']);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input');
    if ($raw) {
        file_put_contents($dataFile, $raw, LOCK_EX);
        echo json_encode(['ok' => true]);
    } else {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Sin datos']);
    }
    exit;
}

if (file_exists($dataFile)) {
    echo file_get_contents($dataFile);
} else {
    echo json_encode(['ok' => true, 'empty' => true]);
}
?>