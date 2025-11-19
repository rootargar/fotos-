<?php
/**
 * PhotoGallery - Ver álbum individual
 */

require_once 'config/config.php';

$album_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$album_id) {
    header('Location: albums.php');
    exit;
}

$albumModel = new Album();
$album = $albumModel->getById($album_id);

if (!$album) {
    header('Location: albums.php');
    exit;
}

// Paginación
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$offset = ($page - 1) * PHOTOS_PER_PAGE;

$photos = $albumModel->getPhotos($album_id, PHOTOS_PER_PAGE, $offset);
$total_photos = $albumModel->countPhotos($album_id);
$total_pages = ceil($total_photos / PHOTOS_PER_PAGE);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($album['name']); ?> - Mi Galería</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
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
                <li><a href="index.php">Galería</a></li>
                <li><a href="albums.php" class="active">Álbumes</a></li>
                <li><a href="favorites.php">Favoritos</a></li>
                <li><a href="admin/">Administrar</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="mb-3">
            <a href="albums.php" class="btn btn-secondary">← Volver a Álbumes</a>
        </div>

        <h1 class="page-title"><?php echo htmlspecialchars($album['name']); ?></h1>

        <?php if ($album['description']): ?>
            <p class="text-light mb-3"><?php echo htmlspecialchars($album['description']); ?></p>
        <?php endif; ?>

        <p class="text-light mb-3">
            <?php echo $total_photos; ?> fotos en este álbum
        </p>

        <?php if (empty($photos)): ?>
            <div class="text-center mt-4">
                <p class="text-light">Este álbum está vacío.</p>
                <a href="admin/upload.php?album_id=<?php echo $album_id; ?>" class="btn btn-primary mt-2">
                    Subir fotos a este álbum
                </a>
            </div>
        <?php else: ?>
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

            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?id=<?php echo $album_id; ?>&page=<?php echo $page - 1; ?>">← Anterior</a>
                    <?php endif; ?>

                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <?php if ($i == $page): ?>
                            <span class="active"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="?id=<?php echo $album_id; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="?id=<?php echo $album_id; ?>&page=<?php echo $page + 1; ?>">Siguiente →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

    <script src="assets/js/gallery.js"></script>
</body>
</html>
