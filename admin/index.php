<?php
/**
 * Panel de Administración - Inicio
 */

require_once '../config/config.php';

$photoModel = new Photo();
$albumModel = new Album();
$tagModel = new Tag();

// Estadísticas
$total_photos = $photoModel->countAll();
$total_albums = $albumModel->countAll();
$total_tags = $tagModel->countAll();
$total_favorites = $photoModel->getDb()->count('photos', 'is_favorite = 1');

// Fotos recientes
$recent_photos = $photoModel->getRecent(8);

// Álbumes populares
$popular_albums = $albumModel->getPopular(5);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Mi Galería</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: var(--shadow-md);
        }
        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        .stat-label {
            color: var(--text-light);
            margin-top: 0.5rem;
        }
        .admin-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .action-card {
            background: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            box-shadow: var(--shadow-md);
            text-align: center;
            transition: var(--transition);
        }
        .action-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }
        .action-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <a href="../index.php" class="logo">📷 Mi Galería</a>
            <ul class="nav-menu">
                <li><a href="../index.php">Ver Galería</a></li>
                <li><a href="index.php" class="active">Panel Admin</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1 class="page-title">Panel de Administración</h1>

        <!-- Estadísticas -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_photos; ?></div>
                <div class="stat-label">Total de Fotos</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_albums; ?></div>
                <div class="stat-label">Álbumes</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_tags; ?></div>
                <div class="stat-label">Etiquetas</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $total_favorites; ?></div>
                <div class="stat-label">Favoritos</div>
            </div>
        </div>

        <!-- Acciones Rápidas -->
        <h2 class="mb-3">Acciones Rápidas</h2>
        <div class="admin-actions">
            <a href="upload.php" class="action-card">
                <div class="action-icon">📤</div>
                <h3>Subir Fotos</h3>
                <p class="text-light">Agregar nuevas fotos a la galería</p>
            </a>
            <a href="albums.php" class="action-card">
                <div class="action-icon">📁</div>
                <h3>Gestionar Álbumes</h3>
                <p class="text-light">Crear y organizar álbumes</p>
            </a>
            <a href="photos.php" class="action-card">
                <div class="action-icon">🖼️</div>
                <h3>Gestionar Fotos</h3>
                <p class="text-light">Editar y eliminar fotos</p>
            </a>
            <a href="tags.php" class="action-card">
                <div class="action-icon">🏷️</div>
                <h3>Gestionar Etiquetas</h3>
                <p class="text-light">Organizar etiquetas</p>
            </a>
        </div>

        <!-- Fotos Recientes -->
        <?php if (!empty($recent_photos)): ?>
            <h2 class="mb-3">Fotos Recientes</h2>
            <div class="photo-grid">
                <?php foreach ($recent_photos as $photo): ?>
                    <div class="photo-card">
                        <div class="photo-card-image">
                            <img src="../<?php echo htmlspecialchars($photo['thumbnail_path']); ?>"
                                 alt="<?php echo htmlspecialchars($photo['title']); ?>">
                        </div>
                        <div class="photo-card-actions">
                            <span class="text-light"><?php echo htmlspecialchars($photo['title'] ?: 'Sin título'); ?></span>
                            <a href="photos.php?edit=<?php echo $photo['id']; ?>" class="btn btn-primary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">
                                Editar
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/gallery.js"></script>
</body>
</html>
