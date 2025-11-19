<?php
/**
 * PhotoGallery - Página Principal
 * Muestra la galería de fotos con paginación
 */

require_once 'config/config.php';

// Obtener página actual
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);

$offset = ($page - 1) * PHOTOS_PER_PAGE;

// Instanciar clases
$photoModel = new Photo();
$albumModel = new Album();

// Obtener fotos
$photos = $photoModel->getAll(PHOTOS_PER_PAGE, $offset);
$total_photos = $photoModel->countAll();
$total_pages = ceil($total_photos / PHOTOS_PER_PAGE);

// Obtener álbumes para el filtro
$albums = $albumModel->getAll();

// Mensaje flash
$flash_message = get_flash_message();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Galería de Fotos</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo">📷 Mi Galería</a>

            <div class="search-bar">
                <input type="text" class="search-input" placeholder="Buscar fotos..." id="searchInput">
                <button class="btn btn-primary" onclick="window.location.href='search.php?q=' + document.getElementById('searchInput').value">
                    Buscar
                </button>
            </div>

            <ul class="nav-menu">
                <li><a href="index.php" class="active">Galería</a></li>
                <li><a href="albums.php">Álbumes</a></li>
                <li><a href="favorites.php">Favoritos</a></li>
                <li><a href="admin/">Administrar</a></li>
            </ul>
        </nav>
    </header>

    <!-- Contenido Principal -->
    <div class="container">
        <?php if ($flash_message): ?>
            <div class="alert alert-<?php echo $flash_message['type']; ?>">
                <?php echo $flash_message['message']; ?>
            </div>
        <?php endif; ?>

        <div class="flex justify-between items-center mb-4">
            <h1 class="page-title">Galería de Fotos</h1>
            <a href="admin/upload.php" class="btn btn-success">+ Subir Fotos</a>
        </div>

        <p class="text-light mb-3">
            Mostrando <?php echo count($photos); ?> de <?php echo $total_photos; ?> fotos
        </p>

        <?php if (empty($photos)): ?>
            <div class="text-center mt-4">
                <p class="text-light">No hay fotos en la galería.</p>
                <a href="admin/upload.php" class="btn btn-primary mt-2">Subir tu primera foto</a>
            </div>
        <?php else: ?>
            <!-- Galería de Fotos -->
            <div class="photo-grid">
                <?php foreach ($photos as $photo): ?>
                    <div class="photo-card" onclick="photoModal.open(<?php echo $photo['id']; ?>)">
                        <div class="photo-card-image">
                            <img src="<?php echo htmlspecialchars($photo['thumbnail_path']); ?>"
                                 alt="<?php echo htmlspecialchars($photo['title']); ?>"
                                 loading="lazy">

                            <div class="photo-card-overlay">
                                <div class="photo-info">
                                    <div class="photo-title">
                                        <?php echo htmlspecialchars($photo['title'] ?: 'Sin título'); ?>
                                    </div>
                                    <div class="photo-meta">
                                        <?php if ($photo['album_name']): ?>
                                            <?php echo htmlspecialchars($photo['album_name']); ?> •
                                        <?php endif; ?>
                                        <?php echo date('d/m/Y', strtotime($photo['uploaded_at'])); ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="photo-card-actions">
                            <button class="favorite-btn <?php echo $photo['is_favorite'] ? 'active' : ''; ?>"
                                    onclick="event.stopPropagation(); toggleFavorite(<?php echo $photo['id']; ?>, this)">
                                <?php echo $photo['is_favorite'] ? '❤️' : '🤍'; ?>
                            </button>

                            <div class="photo-meta">
                                👁️ <?php echo $photo['views']; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Paginación -->
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>">← Anterior</a>
                    <?php endif; ?>

                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?page=<?php echo $page + 1; ?>">Siguiente →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script src="assets/js/gallery.js"></script>
</body>
</html>
