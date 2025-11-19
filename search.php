<?php
/**
 * PhotoGallery - Búsqueda de fotos
 */

require_once 'config/config.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$photos = [];
$total_results = 0;

if (!empty($query)) {
    $photoModel = new Photo();
    $photos = $photoModel->search($query);
    $total_results = count($photos);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar: <?php echo htmlspecialchars($query); ?> - Mi Galería</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <a href="index.php" class="logo">📷 Mi Galería</a>
            <div class="search-bar">
                <input type="text" class="search-input" placeholder="Buscar fotos..."
                       value="<?php echo htmlspecialchars($query); ?>" id="searchInput">
                <button class="btn btn-primary" onclick="window.location.href='search.php?q=' + document.getElementById('searchInput').value">
                    Buscar
                </button>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Galería</a></li>
                <li><a href="albums.php">Álbumes</a></li>
                <li><a href="favorites.php">Favoritos</a></li>
                <li><a href="admin/">Administrar</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title">Resultados de búsqueda</h1>

        <?php if (empty($query)): ?>
            <p>Ingresa un término de búsqueda.</p>
        <?php elseif ($total_results === 0): ?>
            <p>No se encontraron resultados para "<strong><?php echo htmlspecialchars($query); ?></strong>"</p>
        <?php else: ?>
            <p class="mb-3">Se encontraron <strong><?php echo $total_results; ?></strong> fotos para "<strong><?php echo htmlspecialchars($query); ?></strong>"</p>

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
                                        <?php echo htmlspecialchars($photo['album_name'] ?: 'Sin álbum'); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="photo-card-actions">
                            <button class="favorite-btn <?php echo $photo['is_favorite'] ? 'active' : ''; ?>"
                                    onclick="event.stopPropagation(); toggleFavorite(<?php echo $photo['id']; ?>, this)">
                                <?php echo $photo['is_favorite'] ? '❤️' : '🤍'; ?>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="assets/js/gallery.js"></script>
</body>
</html>
