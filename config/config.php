<?php
/**
 * PhotoGallery - Archivo de Configuración
 *
 * INSTRUCCIONES DE INSTALACIÓN:
 * 1. Edita las credenciales de base de datos según tu configuración XAMPP
 * 2. Asegúrate de que las carpetas uploads/ tengan permisos de escritura
 */

// ============================================
// CONFIGURACIÓN DE BASE DE DATOS
// ============================================
define('DB_HOST', 'localhost');           // Host de MySQL (generalmente localhost en XAMPP)
define('DB_NAME', 'photo_gallery');       // Nombre de la base de datos
define('DB_USER', 'root');                // Usuario de MySQL (por defecto 'root' en XAMPP)
define('DB_PASS', '');                    // Contraseña (vacía por defecto en XAMPP)
define('DB_CHARSET', 'utf8mb4');          // Charset para soporte completo UTF-8

// ============================================
// CONFIGURACIÓN DE RUTAS
// ============================================
define('BASE_PATH', __DIR__ . '/..');
define('UPLOAD_PATH', BASE_PATH . '/uploads/photos');
define('THUMBNAIL_PATH', BASE_PATH . '/uploads/thumbnails');

// URLs públicas
define('BASE_URL', 'http://localhost/fotos-');  // Cambia esto según tu configuración
define('UPLOAD_URL', BASE_URL . '/uploads/photos');
define('THUMBNAIL_URL', BASE_URL . '/uploads/thumbnails');

// ============================================
// CONFIGURACIÓN DE SUBIDA DE ARCHIVOS
// ============================================
define('MAX_FILE_SIZE', 10 * 1024 * 1024);  // 10 MB por archivo
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_MIME_TYPES', [
    'image/jpeg',
    'image/png',
    'image/gif',
    'image/webp'
]);

// ============================================
// CONFIGURACIÓN DE IMÁGENES
// ============================================
define('THUMBNAIL_WIDTH', 300);
define('THUMBNAIL_HEIGHT', 300);
define('THUMBNAIL_QUALITY', 85);

define('MAX_IMAGE_WIDTH', 2000);   // Redimensionar imágenes muy grandes
define('MAX_IMAGE_HEIGHT', 2000);
define('IMAGE_QUALITY', 90);

// ============================================
// CONFIGURACIÓN DE PAGINACIÓN
// ============================================
define('PHOTOS_PER_PAGE', 24);
define('ALBUMS_PER_PAGE', 12);
define('SEARCH_RESULTS_PER_PAGE', 24);

// ============================================
// CONFIGURACIÓN DE ZONA HORARIA
// ============================================
date_default_timezone_set('America/Mexico_City');  // Cambia según tu ubicación

// ============================================
// CONFIGURACIÓN DE ERRORES (DESARROLLO)
// ============================================
// En producción, cambia a 0
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ============================================
// CONFIGURACIÓN DE SESIÓN
// ============================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// FUNCIONES AUXILIARES
// ============================================

/**
 * Función para sanitizar entrada de usuario
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Función para formatear tamaño de archivo
 */
function format_file_size($bytes) {
    if ($bytes >= 1073741824) {
        return number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        return number_format($bytes / 1024, 2) . ' KB';
    } else {
        return $bytes . ' bytes';
    }
}

/**
 * Función para crear slug de texto
 */
function create_slug($text) {
    $text = mb_strtolower($text, 'UTF-8');

    // Reemplazar caracteres especiales
    $replacements = [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
        'ñ' => 'n', 'ü' => 'u',
        'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u',
        'Ñ' => 'n', 'Ü' => 'u'
    ];

    $text = strtr($text, $replacements);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    $text = trim($text, '-');

    return $text;
}

/**
 * Función para redirigir
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Función para verificar si es una petición AJAX
 */
function is_ajax_request() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
}

/**
 * Función para devolver respuesta JSON
 */
function json_response($data, $status_code = 200) {
    http_response_code($status_code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}

/**
 * Función para establecer mensaje flash
 */
function set_flash_message($message, $type = 'info') {
    $_SESSION['flash_message'] = [
        'message' => $message,
        'type' => $type  // success, error, warning, info
    ];
}

/**
 * Función para obtener y limpiar mensaje flash
 */
function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

// ============================================
// AUTO-CARGAR CLASES
// ============================================
spl_autoload_register(function ($class_name) {
    $file = BASE_PATH . '/includes/' . $class_name . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});
