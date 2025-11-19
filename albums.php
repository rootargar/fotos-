<?php
/**
 * PhotoGallery - Lista de álbumes
 */

require_once 'config/config.php';

$albumModel = new Album();
$albums = $albumModel->getAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Álbumes - Mi Galería</title>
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
        <div class="flex justify-between items-center mb-4">
            <h1 class="page-title">Álbumes</h1>
            <a href="admin/albums.php" class="btn btn-success">+ Crear Álbum</a>
        </div>

        <?php if (empty($albums)): ?>
            <div class="text-center mt-4">
                <p class="text-light">No hay álbumes creados.</p>
                <a href="admin/albums.php" class="btn btn-primary mt-2">Crear tu primer álbum</a>
            </div>
        <?php else: ?>
            <div class="album-grid">
                <?php foreach ($albums as $album): ?>
                    <a href="album.php?id=<?php echo $album['id']; ?>" class="album-card">
                        <div class="album-cover">
                            <?php if ($album['photo_count'] > 0): ?>
                                <?php
                                $photoModel = new Photo();
                                $albumPhotos = $photoModel->getAll(1, 0);
                                $coverPhoto = !empty($albumPhotos) ? $albumPhotos[0] : null;
                                ?>
                                <?php if ($coverPhoto): ?>
                                    <img src="<?php echo htmlspecialchars($coverPhoto['thumbnail_path']); ?>"
                                         alt="<?php echo htmlspecialchars($album['name']); ?>">
                                <?php endif; ?>
                            <?php else: ?>
                                <div style="display: flex; align-items: center; justify-content: center; height: 100%; font-size: 3rem; color: #ccc;">
                                    📁
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="album-body">
                            <h3 class="album-title"><?php echo htmlspecialchars($album['name']); ?></h3>

                            <?php if ($album['description']): ?>
                                <p class="album-description">
                                    <?php echo htmlspecialchars($album['description']); ?>
                                </p>
                            <?php endif; ?>

                            <div class="album-stats">
                                <span>📷 <?php echo $album['photo_count']; ?> fotos</span>
                                <?php if ($album['last_upload']): ?>
                                    <span>🕒 <?php echo date('d/m/Y', strtotime($album['last_upload'])); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="assets/js/gallery.js"></script>
</body>
</html>
