<?php
/**
 * API - Búsqueda de fotos
 */

require_once '../config/config.php';

header('Content-Type: application/json');

if (!isset($_GET['q'])) {
    json_response(['success' => false, 'error' => 'Término de búsqueda no proporcionado'], 400);
}

$query = trim($_GET['q']);

if (strlen($query) < 2) {
    json_response(['success' => true, 'results' => []]);
}

$photoModel = new Photo();
$photos = $photoModel->search($query, 20); // Limitar a 20 resultados

json_response(['success' => true, 'results' => $photos]);
