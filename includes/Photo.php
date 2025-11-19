<?php
/**
 * Photo - Clase para manejar fotos
 * Incluye subida, procesamiento, extracción EXIF y CRUD
 */

class Photo {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Subir una foto
     */
    public function upload($file, $album_id = null, $title = '', $description = '') {
        // Validar archivo
        if (!$this->validateFile($file)) {
            return ['success' => false, 'error' => 'Archivo no válido'];
        }

        // Generar nombre único
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = uniqid('photo_', true) . '.' . $extension;

        $file_path = UPLOAD_PATH . '/' . $filename;
        $thumbnail_path = THUMBNAIL_PATH . '/' . $filename;

        // Mover archivo
        if (!move_uploaded_file($file['tmp_name'], $file_path)) {
            return ['success' => false, 'error' => 'Error al subir el archivo'];
        }

        // Crear miniatura
        $this->createThumbnail($file_path, $thumbnail_path);

        // Extraer metadatos EXIF
        $exif_data = $this->extractExif($file_path);

        // Obtener dimensiones de la imagen
        list($width, $height) = getimagesize($file_path);

        // Si no hay título, usar nombre original sin extensión
        if (empty($title)) {
            $title = pathinfo($file['name'], PATHINFO_FILENAME);
        }

        // Insertar en base de datos
        $sql = "INSERT INTO photos (
                    album_id, filename, original_filename, title, description,
                    file_path, thumbnail_path, file_size, mime_type, width, height,
                    camera_make, camera_model, lens, focal_length, aperture,
                    shutter_speed, iso, taken_at, gps_latitude, gps_longitude
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $params = [
            $album_id,
            $filename,
            $file['name'],
            $title,
            $description,
            'uploads/photos/' . $filename,
            'uploads/thumbnails/' . $filename,
            $file['size'],
            $file['type'],
            $width,
            $height,
            $exif_data['camera_make'] ?? null,
            $exif_data['camera_model'] ?? null,
            $exif_data['lens'] ?? null,
            $exif_data['focal_length'] ?? null,
            $exif_data['aperture'] ?? null,
            $exif_data['shutter_speed'] ?? null,
            $exif_data['iso'] ?? null,
            $exif_data['taken_at'] ?? null,
            $exif_data['gps_latitude'] ?? null,
            $exif_data['gps_longitude'] ?? null
        ];

        $photo_id = $this->db->insert($sql, $params);

        if ($photo_id) {
            return ['success' => true, 'photo_id' => $photo_id, 'filename' => $filename];
        } else {
            // Limpiar archivos si falla la inserción
            @unlink($file_path);
            @unlink($thumbnail_path);
            return ['success' => false, 'error' => 'Error al guardar en la base de datos'];
        }
    }

    /**
     * Validar archivo antes de subir
     */
    private function validateFile($file) {
        // Verificar errores de subida
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Verificar tamaño
        if ($file['size'] > MAX_FILE_SIZE) {
            return false;
        }

        // Verificar extensión
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ALLOWED_EXTENSIONS)) {
            return false;
        }

        // Verificar MIME type
        if (!in_array($file['type'], ALLOWED_MIME_TYPES)) {
            return false;
        }

        return true;
    }

    /**
     * Crear miniatura de una imagen
     */
    private function createThumbnail($source, $destination) {
        list($width, $height, $type) = getimagesize($source);

        // Crear imagen desde el archivo fuente
        switch ($type) {
            case IMAGETYPE_JPEG:
                $image = imagecreatefromjpeg($source);
                break;
            case IMAGETYPE_PNG:
                $image = imagecreatefrompng($source);
                break;
            case IMAGETYPE_GIF:
                $image = imagecreatefromgif($source);
                break;
            case IMAGETYPE_WEBP:
                $image = imagecreatefromwebp($source);
                break;
            default:
                return false;
        }

        if (!$image) {
            return false;
        }

        // Calcular dimensiones manteniendo proporción
        $thumb_width = THUMBNAIL_WIDTH;
        $thumb_height = THUMBNAIL_HEIGHT;

        $ratio = min($thumb_width / $width, $thumb_height / $height);
        $new_width = round($width * $ratio);
        $new_height = round($height * $ratio);

        // Crear imagen miniatura
        $thumbnail = imagecreatetruecolor($new_width, $new_height);

        // Preservar transparencia para PNG y GIF
        if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
            imagealphablending($thumbnail, false);
            imagesavealpha($thumbnail, true);
            $transparent = imagecolorallocatealpha($thumbnail, 255, 255, 255, 127);
            imagefilledrectangle($thumbnail, 0, 0, $new_width, $new_height, $transparent);
        }

        // Redimensionar
        imagecopyresampled($thumbnail, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

        // Guardar miniatura
        switch ($type) {
            case IMAGETYPE_JPEG:
                imagejpeg($thumbnail, $destination, THUMBNAIL_QUALITY);
                break;
            case IMAGETYPE_PNG:
                imagepng($thumbnail, $destination, 9);
                break;
            case IMAGETYPE_GIF:
                imagegif($thumbnail, $destination);
                break;
            case IMAGETYPE_WEBP:
                imagewebp($thumbnail, $destination, THUMBNAIL_QUALITY);
                break;
        }

        imagedestroy($image);
        imagedestroy($thumbnail);

        return true;
    }

    /**
     * Extraer metadatos EXIF de una foto
     */
    private function extractExif($file_path) {
        $exif_data = [];

        if (!function_exists('exif_read_data')) {
            return $exif_data;
        }

        $exif = @exif_read_data($file_path, 0, true);

        if ($exif === false) {
            return $exif_data;
        }

        // Marca y modelo de cámara
        if (isset($exif['IFD0']['Make'])) {
            $exif_data['camera_make'] = trim($exif['IFD0']['Make']);
        }
        if (isset($exif['IFD0']['Model'])) {
            $exif_data['camera_model'] = trim($exif['IFD0']['Model']);
        }

        // Lente
        if (isset($exif['EXIF']['LensModel'])) {
            $exif_data['lens'] = trim($exif['EXIF']['LensModel']);
        }

        // Distancia focal
        if (isset($exif['EXIF']['FocalLength'])) {
            $focal = $exif['EXIF']['FocalLength'];
            if (strpos($focal, '/') !== false) {
                $parts = explode('/', $focal);
                $focal = round($parts[0] / $parts[1]);
            }
            $exif_data['focal_length'] = $focal . 'mm';
        }

        // Apertura
        if (isset($exif['EXIF']['FNumber'])) {
            $aperture = $exif['EXIF']['FNumber'];
            if (strpos($aperture, '/') !== false) {
                $parts = explode('/', $aperture);
                $aperture = round($parts[0] / $parts[1], 1);
            }
            $exif_data['aperture'] = 'f/' . $aperture;
        }

        // Velocidad de obturación
        if (isset($exif['EXIF']['ExposureTime'])) {
            $exif_data['shutter_speed'] = $exif['EXIF']['ExposureTime'] . 's';
        }

        // ISO
        if (isset($exif['EXIF']['ISOSpeedRatings'])) {
            $exif_data['iso'] = 'ISO ' . $exif['EXIF']['ISOSpeedRatings'];
        }

        // Fecha de captura
        if (isset($exif['EXIF']['DateTimeOriginal'])) {
            $date = DateTime::createFromFormat('Y:m:d H:i:s', $exif['EXIF']['DateTimeOriginal']);
            if ($date) {
                $exif_data['taken_at'] = $date->format('Y-m-d H:i:s');
            }
        }

        // GPS
        if (isset($exif['GPS']['GPSLatitude']) && isset($exif['GPS']['GPSLongitude'])) {
            $exif_data['gps_latitude'] = $this->getGps($exif['GPS']['GPSLatitude'], $exif['GPS']['GPSLatitudeRef']);
            $exif_data['gps_longitude'] = $this->getGps($exif['GPS']['GPSLongitude'], $exif['GPS']['GPSLongitudeRef']);
        }

        return $exif_data;
    }

    /**
     * Convertir coordenadas GPS a formato decimal
     */
    private function getGps($exifCoord, $hemi) {
        $degrees = count($exifCoord) > 0 ? $this->gps2Num($exifCoord[0]) : 0;
        $minutes = count($exifCoord) > 1 ? $this->gps2Num($exifCoord[1]) : 0;
        $seconds = count($exifCoord) > 2 ? $this->gps2Num($exifCoord[2]) : 0;

        $flip = ($hemi == 'W' or $hemi == 'S') ? -1 : 1;

        return $flip * ($degrees + $minutes / 60 + $seconds / 3600);
    }

    private function gps2Num($coordPart) {
        $parts = explode('/', $coordPart);
        if (count($parts) <= 0) return 0;
        if (count($parts) == 1) return $parts[0];
        return floatval($parts[0]) / floatval($parts[1]);
    }

    /**
     * Obtener una foto por ID
     */
    public function getById($id) {
        $sql = "SELECT p.*, a.name as album_name
                FROM photos p
                LEFT JOIN albums a ON p.album_id = a.id
                WHERE p.id = ?";
        return $this->db->queryOne($sql, [$id]);
    }

    /**
     * Obtener todas las fotos con paginación
     */
    public function getAll($limit = null, $offset = 0, $order_by = 'uploaded_at', $order = 'DESC') {
        $sql = "SELECT p.*, a.name as album_name
                FROM photos p
                LEFT JOIN albums a ON p.album_id = a.id
                ORDER BY p.$order_by $order";

        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }

        return $this->db->query($sql);
    }

    /**
     * Actualizar información de una foto
     */
    public function update($id, $data) {
        $fields = [];
        $params = [];

        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $params[] = $value;
        }

        $params[] = $id;

        $sql = "UPDATE photos SET " . implode(', ', $fields) . " WHERE id = ?";
        return $this->db->execute($sql, $params);
    }

    /**
     * Eliminar una foto
     */
    public function delete($id) {
        $photo = $this->getById($id);

        if (!$photo) {
            return false;
        }

        // Eliminar archivos físicos
        $file_path = BASE_PATH . '/' . $photo['file_path'];
        $thumbnail_path = BASE_PATH . '/' . $photo['thumbnail_path'];

        @unlink($file_path);
        @unlink($thumbnail_path);

        // Eliminar de base de datos (tags se eliminan automáticamente por CASCADE)
        $sql = "DELETE FROM photos WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }

    /**
     * Marcar/desmarcar como favorita
     */
    public function toggleFavorite($id) {
        $sql = "UPDATE photos SET is_favorite = NOT is_favorite WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }

    /**
     * Obtener fotos favoritas
     */
    public function getFavorites($limit = null, $offset = 0) {
        $sql = "SELECT p.*, a.name as album_name
                FROM photos p
                LEFT JOIN albums a ON p.album_id = a.id
                WHERE p.is_favorite = 1
                ORDER BY p.uploaded_at DESC";

        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }

        return $this->db->query($sql);
    }

    /**
     * Incrementar contador de vistas
     */
    public function incrementViews($id) {
        $sql = "UPDATE photos SET views = views + 1 WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }

    /**
     * Buscar fotos
     */
    public function search($query, $limit = null, $offset = 0) {
        $sql = "SELECT DISTINCT p.*, a.name as album_name
                FROM photos p
                LEFT JOIN albums a ON p.album_id = a.id
                LEFT JOIN photo_tags pt ON p.id = pt.photo_id
                LEFT JOIN tags t ON pt.tag_id = t.id
                WHERE
                    p.title LIKE ? OR
                    p.description LIKE ? OR
                    p.original_filename LIKE ? OR
                    a.name LIKE ? OR
                    t.name LIKE ? OR
                    p.camera_make LIKE ? OR
                    p.camera_model LIKE ?
                ORDER BY p.uploaded_at DESC";

        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }

        $search = "%$query%";
        $params = array_fill(0, 7, $search);

        return $this->db->query($sql, $params);
    }

    /**
     * Contar fotos
     */
    public function countAll() {
        return $this->db->count('photos');
    }

    /**
     * Obtener fotos recientes
     */
    public function getRecent($limit = 12) {
        return $this->getAll($limit, 0, 'uploaded_at', 'DESC');
    }

    /**
     * Obtener fotos aleatorias
     */
    public function getRandom($limit = 12) {
        $sql = "SELECT p.*, a.name as album_name
                FROM photos p
                LEFT JOIN albums a ON p.album_id = a.id
                ORDER BY RAND()
                LIMIT ?";

        return $this->db->query($sql, [$limit]);
    }

    /**
     * Obtener tags de una foto
     */
    public function getTags($photo_id) {
        $sql = "SELECT t.* FROM tags t
                INNER JOIN photo_tags pt ON t.id = pt.tag_id
                WHERE pt.photo_id = ?
                ORDER BY t.name";

        return $this->db->query($sql, [$photo_id]);
    }

    /**
     * Agregar tag a una foto
     */
    public function addTag($photo_id, $tag_id) {
        $sql = "INSERT IGNORE INTO photo_tags (photo_id, tag_id) VALUES (?, ?)";
        return $this->db->execute($sql, [$photo_id, $tag_id]);
    }

    /**
     * Eliminar tag de una foto
     */
    public function removeTag($photo_id, $tag_id) {
        $sql = "DELETE FROM photo_tags WHERE photo_id = ? AND tag_id = ?";
        return $this->db->execute($sql, [$photo_id, $tag_id]);
    }
}
