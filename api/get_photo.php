<?php
/**
 * API - Obtener información de una foto
 */

require_once '../config/config.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    json_response(['success' => false, 'error' => 'ID no proporcionado'], 400);
}

$photo_id = (int)$_GET['id'];

$photoModel = new Photo();
$photo = $photoModel->getById($photo_id);

if (!$photo) {
    json_response(['success' => false, 'error' => 'Foto no encontrada'], 404);
}

// Incrementar contador de vistas
$photoModel->incrementViews($photo_id);

// Obtener tags
$tags = $photoModel->getTags($photo_id);
$photo['tags'] = $tags;

json_response(['success' => true, 'photo' => $photo]);
