<?php
/**
 * Tag - Clase para manejar etiquetas de fotos
 */

class Tag {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Crear un nuevo tag
     */
    public function create($name, $description = '') {
        $slug = create_slug($name);

        // Verificar si ya existe
        if ($this->getBySlug($slug)) {
            return false;
        }

        $sql = "INSERT INTO tags (name, slug, description) VALUES (?, ?, ?)";
        return $this->db->insert($sql, [$name, $slug, $description]);
    }

    /**
     * Obtener un tag por ID
     */
    public function getById($id) {
        $sql = "SELECT * FROM tags WHERE id = ?";
        return $this->db->queryOne($sql, [$id]);
    }

    /**
     * Obtener un tag por slug
     */
    public function getBySlug($slug) {
        $sql = "SELECT * FROM tags WHERE slug = ?";
        return $this->db->queryOne($sql, [$slug]);
    }

    /**
     * Obtener un tag por nombre
     */
    public function getByName($name) {
        $sql = "SELECT * FROM tags WHERE name = ?";
        return $this->db->queryOne($sql, [$name]);
    }

    /**
     * Obtener todos los tags con estadísticas
     */
    public function getAll($limit = null, $offset = 0) {
        $sql = "SELECT
                    t.*,
                    COUNT(pt.photo_id) as photo_count
                FROM tags t
                LEFT JOIN photo_tags pt ON t.id = pt.tag_id
                GROUP BY t.id
                ORDER BY t.name ASC";

        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }

        return $this->db->query($sql);
    }

    /**
     * Actualizar un tag
     */
    public function update($id, $name, $description = '') {
        $slug = create_slug($name);

        $sql = "UPDATE tags SET name = ?, slug = ?, description = ? WHERE id = ?";
        return $this->db->execute($sql, [$name, $slug, $description, $id]);
    }

    /**
     * Eliminar un tag
     */
    public function delete($id) {
        // Las relaciones en photo_tags se eliminan automáticamente por CASCADE
        $sql = "DELETE FROM tags WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }

    /**
     * Obtener fotos con un tag específico
     */
    public function getPhotos($tag_id, $limit = null, $offset = 0) {
        $sql = "SELECT p.*, a.name as album_name
                FROM photos p
                INNER JOIN photo_tags pt ON p.id = pt.photo_id
                LEFT JOIN albums a ON p.album_id = a.id
                WHERE pt.tag_id = ?
                ORDER BY p.uploaded_at DESC";

        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }

        return $this->db->query($sql, [$tag_id]);
    }

    /**
     * Contar fotos con un tag
     */
    public function countPhotos($tag_id) {
        return $this->db->count('photo_tags', 'tag_id = ?', [$tag_id]);
    }

    /**
     * Contar total de tags
     */
    public function countAll() {
        return $this->db->count('tags');
    }

    /**
     * Buscar tags por nombre
     */
    public function search($query) {
        $sql = "SELECT
                    t.*,
                    COUNT(pt.photo_id) as photo_count
                FROM tags t
                LEFT JOIN photo_tags pt ON t.id = pt.tag_id
                WHERE t.name LIKE ? OR t.description LIKE ?
                GROUP BY t.id
                ORDER BY t.name ASC";

        $search = "%$query%";
        return $this->db->query($sql, [$search, $search]);
    }

    /**
     * Obtener tags más populares (más usados)
     */
    public function getPopular($limit = 20) {
        $sql = "SELECT
                    t.*,
                    COUNT(pt.photo_id) as photo_count
                FROM tags t
                INNER JOIN photo_tags pt ON t.id = pt.tag_id
                GROUP BY t.id
                HAVING photo_count > 0
                ORDER BY photo_count DESC
                LIMIT ?";

        return $this->db->query($sql, [$limit]);
    }

    /**
     * Obtener o crear tag por nombre
     */
    public function getOrCreate($name, $description = '') {
        $tag = $this->getByName($name);

        if ($tag) {
            return $tag['id'];
        }

        return $this->create($name, $description);
    }

    /**
     * Sincronizar tags de una foto (agregar nuevos, mantener existentes)
     */
    public function syncPhotoTags($photo_id, $tag_names) {
        // Eliminar tags actuales
        $sql = "DELETE FROM photo_tags WHERE photo_id = ?";
        $this->db->execute($sql, [$photo_id]);

        // Agregar nuevos tags
        foreach ($tag_names as $tag_name) {
            $tag_name = trim($tag_name);
            if (empty($tag_name)) continue;

            $tag_id = $this->getOrCreate($tag_name);
            if ($tag_id) {
                $sql = "INSERT INTO photo_tags (photo_id, tag_id) VALUES (?, ?)";
                $this->db->execute($sql, [$photo_id, $tag_id]);
            }
        }

        return true;
    }
}
