<?php
/**
 * Album - Clase para manejar álbumes/categorías de fotos
 */

class Album {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Crear un nuevo álbum
     */
    public function create($name, $description = '') {
        $sql = "INSERT INTO albums (name, description) VALUES (?, ?)";
        return $this->db->insert($sql, [$name, $description]);
    }

    /**
     * Obtener un álbum por ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM albums WHERE id = ?";
        return $this->db->queryOne($sql, [$id]);
    }

    /**
     * Obtener todos los álbumes con estadísticas
     */
    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT
                    a.*,
                    COUNT(p.id) as photo_count,
                    MAX(p.uploaded_at) as last_upload
                FROM albums a
                LEFT JOIN photos p ON a.id = p.album_id
                GROUP BY a.id
                ORDER BY a.name ASC";

        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }

        return $this->db->query($sql);
    }

    /**
     * Actualizar un álbum
     */
    public function update($id, $name, $description = '') {
        $sql = "UPDATE albums SET name = ?, description = ? WHERE id = ?";
        return $this->db->execute($sql, [$name, $description, $id]);
    }

    /**
     * Eliminar un álbum
     */
    public function delete($id) {
        // Las fotos se asignarán a NULL (sin álbum) gracias a ON DELETE SET NULL
        $sql = "DELETE FROM albums WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }

    /**
     * Establecer foto de portada del álbum
     */
    public function setCoverPhoto($album_id, $photo_id) {
        $sql = "UPDATE albums SET cover_photo_id = ? WHERE id = ?";
        return $this->db->execute($sql, [$photo_id, $album_id]);
    }

    /**
     * Obtener fotos de un álbum
     */
    public function getPhotos($album_id, $limit = null, $offset = 0) {
        $sql = "SELECT * FROM photos WHERE album_id = ? ORDER BY uploaded_at DESC";

        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }

        return $this->db->query($sql, [$album_id]);
    }

    /**
     * Contar fotos en un álbum
     */
    public function countPhotos($album_id) {
        return $this->db->count('photos', 'album_id = ?', [$album_id]);
    }

    /**
     * Contar total de álbumes
     */
    public function countAll() {
        return $this->db->count('albums');
    }

    /**
     * Buscar álbumes por nombre
     */
    public function search($query) {
        $sql = "SELECT
                    a.*,
                    COUNT(p.id) as photo_count
                FROM albums a
                LEFT JOIN photos p ON a.id = p.album_id
                WHERE a.name LIKE ? OR a.description LIKE ?
                GROUP BY a.id
                ORDER BY a.name ASC";

        $search = "%$query%";
        return $this->db->query($sql, [$search, $search]);
    }

    /**
     * Obtener álbumes más populares (con más fotos)
     */
    public function getPopular($limit = 10) {
        $sql = "SELECT
                    a.*,
                    COUNT(p.id) as photo_count
                FROM albums a
                LEFT JOIN photos p ON a.id = p.album_id
                GROUP BY a.id
                HAVING photo_count > 0
                ORDER BY photo_count DESC
                LIMIT ?";

        return $this->db->query($sql, [$limit]);
    }

    /**
     * Obtener álbumes recientes (últimos con actividad)
     */
    public function getRecent($limit = 10) {
        $sql = "SELECT
                    a.*,
                    COUNT(p.id) as photo_count,
                    MAX(p.uploaded_at) as last_upload
                FROM albums a
                INNER JOIN photos p ON a.id = p.album_id
                GROUP BY a.id
                ORDER BY last_upload DESC
                LIMIT ?";

        return $this->db->query($sql, [$limit]);
    }
}
