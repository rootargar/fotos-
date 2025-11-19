<?php
/**
 * API - Marcar/desmarcar foto como favorita
 */

require_once '../config/config.php';

header('Content-Type: application/json');

// Obtener datos JSON
$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!isset($data['photo_id'])) {
    json_response(['success' => false, 'error' => 'ID no proporcionado'], 400);
}

$photo_id = (int)$data['photo_id'];

$photoModel = new Photo();
$result = $photoModel->toggleFavorite($photo_id);

if ($result) {
    // Obtener estado actual
    $photo = $photoModel->getById($photo_id);
    json_response([
        'success' => true,
        'is_favorite' => (bool)$photo['is_favorite']
    ]);
} else {
    json_response(['success' => false, 'error' => 'Error al actualizar favorito'], 500);
}
