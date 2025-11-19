<?php
/**
 * PhotoGallery - Fotos favoritas
 */

require_once 'config/config.php';

$photoModel = new Photo();

// Paginación
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$offset = ($page - 1) * PHOTOS_PER_PAGE;

$photos = $photoModel->getFavorites(PHOTOS_PER_PAGE, $offset);
$total_favorites = $photoModel->getDb()->count('photos', 'is_favorite = 1');
$total_pages = ceil($total_favorites / PHOTOS_PER_PAGE);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favoritos - Mi Galería</title>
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
                <li><a href="albums.php">Álbumes</a></li>
                <li><a href="favorites.php" class="active">Favoritos</a></li>
                <li><a href="admin/">Administrar</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title">❤️ Fotos Favoritas</h1>

        <p class="text-light mb-3">
            Tienes <?php echo $total_favorites; ?> fotos marcadas como favoritas
        </p>

        <?php if (empty($photos)): ?>
            <div class="text-center mt-4">
                <p class="text-light">No tienes fotos favoritas aún.</p>
                <p class="text-light">Marca fotos como favoritas haciendo clic en el corazón.</p>
                <a href="index.php" class="btn btn-primary mt-2">Explorar la galería</a>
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
                                        <?php if ($photo['album_name']): ?>
                                            <?php echo htmlspecialchars($photo['album_name']); ?> •
                                        <?php endif; ?>
                                        <?php echo date('d/m/Y', strtotime($photo['uploaded_at'])); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="photo-card-actions">
                            <button class="favorite-btn active"
                                    onclick="event.stopPropagation(); toggleFavorite(<?php echo $photo['id']; ?>, this); setTimeout(() => location.reload(), 500);">
                                ❤️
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
