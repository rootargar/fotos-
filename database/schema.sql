-- ============================================
-- PhotoGallery - Base de Datos
-- Compatible con MySQL 5.7+ / MariaDB 10.2+
-- ============================================

CREATE DATABASE IF NOT EXISTS photo_gallery CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE photo_gallery;

-- ============================================
-- Tabla: albums
-- Almacena las categorías/álbumes de fotos
-- ============================================
CREATE TABLE IF NOT EXISTS albums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    cover_photo_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: photos
-- Almacena información de cada fotografía
-- ============================================
CREATE TABLE IF NOT EXISTS photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    album_id INT DEFAULT NULL,
    filename VARCHAR(255) NOT NULL,
    original_filename VARCHAR(255) NOT NULL,
    title VARCHAR(255),
    description TEXT,
    file_path VARCHAR(500) NOT NULL,
    thumbnail_path VARCHAR(500),
    file_size INT,
    mime_type VARCHAR(100),
    width INT,
    height INT,

    -- Metadatos EXIF
    camera_make VARCHAR(100),
    camera_model VARCHAR(100),
    lens VARCHAR(100),
    focal_length VARCHAR(50),
    aperture VARCHAR(50),
    shutter_speed VARCHAR(50),
    iso VARCHAR(50),
    taken_at DATETIME,
    gps_latitude DECIMAL(10, 8),
    gps_longitude DECIMAL(11, 8),

    -- Control
    is_favorite TINYINT(1) DEFAULT 0,
    views INT DEFAULT 0,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (album_id) REFERENCES albums(id) ON DELETE SET NULL,
    INDEX idx_album (album_id),
    INDEX idx_favorite (is_favorite),
    INDEX idx_taken_at (taken_at),
    INDEX idx_uploaded_at (uploaded_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: tags
-- Almacena las etiquetas disponibles
-- ============================================
CREATE TABLE IF NOT EXISTS tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_name (name),
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: photo_tags
-- Relación muchos-a-muchos entre photos y tags
-- ============================================
CREATE TABLE IF NOT EXISTS photo_tags (
    photo_id INT NOT NULL,
    tag_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (photo_id, tag_id),
    FOREIGN KEY (photo_id) REFERENCES photos(id) ON DELETE CASCADE,
    FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE,
    INDEX idx_photo (photo_id),
    INDEX idx_tag (tag_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Tabla: settings
-- Configuraciones de la aplicación
-- ============================================
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Datos iniciales
-- ============================================

-- Álbum por defecto
INSERT INTO albums (name, description) VALUES
('Sin Álbum', 'Fotos sin categorizar'),
('Favoritas', 'Mis fotos favoritas');

-- Configuraciones iniciales
INSERT INTO settings (setting_key, setting_value) VALUES
('gallery_title', 'Mi Galería de Fotos'),
('photos_per_page', '24'),
('thumbnail_width', '300'),
('thumbnail_height', '300'),
('max_upload_size', '10485760'),
('allowed_extensions', 'jpg,jpeg,png,gif,webp');

-- ============================================
-- Vistas útiles
-- ============================================

-- Vista: Fotos con información de álbum y conteo de tags
CREATE OR REPLACE VIEW v_photos_complete AS
SELECT
    p.*,
    a.name as album_name,
    COUNT(DISTINCT pt.tag_id) as tags_count
FROM photos p
LEFT JOIN albums a ON p.album_id = a.id
LEFT JOIN photo_tags pt ON p.id = pt.photo_id
GROUP BY p.id;

-- Vista: Álbumes con conteo de fotos
CREATE OR REPLACE VIEW v_albums_stats AS
SELECT
    a.*,
    COUNT(p.id) as photo_count,
    MAX(p.uploaded_at) as last_upload
FROM albums a
LEFT JOIN photos p ON a.id = p.album_id
GROUP BY a.id;

-- Vista: Tags con conteo de fotos
CREATE OR REPLACE VIEW v_tags_stats AS
SELECT
    t.*,
    COUNT(pt.photo_id) as photo_count
FROM tags t
LEFT JOIN photo_tags pt ON t.id = pt.tag_id
GROUP BY t.id;

-- ============================================
-- Procedimientos almacenados útiles
-- ============================================

DELIMITER //

-- Procedimiento: Obtener fotos aleatorias
CREATE PROCEDURE sp_get_random_photos(IN limit_count INT)
BEGIN
    SELECT * FROM photos
    ORDER BY RAND()
    LIMIT limit_count;
END //

-- Procedimiento: Buscar fotos
CREATE PROCEDURE sp_search_photos(IN search_term VARCHAR(255))
BEGIN
    SELECT DISTINCT p.* FROM photos p
    LEFT JOIN albums a ON p.album_id = a.id
    LEFT JOIN photo_tags pt ON p.id = pt.photo_id
    LEFT JOIN tags t ON pt.tag_id = t.id
    WHERE
        p.title LIKE CONCAT('%', search_term, '%') OR
        p.description LIKE CONCAT('%', search_term, '%') OR
        p.original_filename LIKE CONCAT('%', search_term, '%') OR
        a.name LIKE CONCAT('%', search_term, '%') OR
        t.name LIKE CONCAT('%', search_term, '%') OR
        p.camera_make LIKE CONCAT('%', search_term, '%') OR
        p.camera_model LIKE CONCAT('%', search_term, '%')
    ORDER BY p.uploaded_at DESC;
END //

DELIMITER ;

-- ============================================
-- Índices de texto completo para búsqueda
-- ============================================
ALTER TABLE photos ADD FULLTEXT INDEX ft_search (title, description, original_filename);
ALTER TABLE albums ADD FULLTEXT INDEX ft_search (name, description);
ALTER TABLE tags ADD FULLTEXT INDEX ft_search (name, description);
