<?php
/**
 * Panel de Administración - Gestionar Fotos
 */

require_once '../config/config.php';

$photoModel = new Photo();
$albumModel = new Album();
$tagModel = new Tag();

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update':
                $id = (int)$_POST['id'];
                $data = [
                    'title' => sanitize_input($_POST['title']),
                    'description' => sanitize_input($_POST['description'] ?? ''),
                    'album_id' => !empty($_POST['album_id']) ? (int)$_POST['album_id'] : null
                ];
                $photoModel->update($id, $data);

                // Actualizar tags
                if (isset($_POST['tags'])) {
                    $tags = array_map('trim', explode(',', $_POST['tags']));
                    $tagModel->syncPhotoTags($id, $tags);
                }

                set_flash_message('Foto actualizada exitosamente.', 'success');
                break;

            case 'delete':
                $id = (int)$_POST['id'];
                $photoModel->delete($id);
                set_flash_message('Foto eliminada.', 'success');
                break;
        }
        header('Location: photos.php');
        exit;
    }
}

// Paginación
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max($page, 1);
$offset = ($page - 1) * PHOTOS_PER_PAGE;

$photos = $photoModel->getAll(PHOTOS_PER_PAGE, $offset);
$total_photos = $photoModel->countAll();
$total_pages = ceil($total_photos / PHOTOS_PER_PAGE);

// Modo edición
$editing = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$photo_to_edit = null;
$photo_tags = [];
if ($editing) {
    $photo_to_edit = $photoModel->getById($editing);
    $photo_tags = $photoModel->getTags($editing);
}

$albums = $albumModel->getAll();
$flash_message = get_flash_message();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Fotos - Panel Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class="header">
        <nav class="navbar">
            <a href="../index.php" class="logo">📷 Mi Galería</a>
            <ul class="nav-menu">
                <li><a href="../index.php">Ver Galería</a></li>
                <li><a href="index.php">Panel Admin</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <?php if ($flash_message): ?>
            <div class="alert alert-<?php echo $flash_message['type']; ?>">
                <?php echo $flash_message['message']; ?>
            </div>
        <?php endif; ?>

        <div class="mb-3">
            <a href="index.php" class="btn btn-secondary">← Volver al Panel</a>
        </div>

        <h1 class="page-title">Gestionar Fotos</h1>

        <!-- Formulario de Edición -->
        <?php if ($photo_to_edit): ?>
            <div style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: var(--shadow-md); margin-bottom: 2rem;">
                <h2 class="mb-3">Editar Foto</h2>

                <div class="flex gap-3" style="flex-wrap: wrap;">
                    <div style="flex: 0 0 300px;">
                        <img src="../<?php echo htmlspecialchars($photo_to_edit['file_path']); ?>"
                             alt="<?php echo htmlspecialchars($photo_to_edit['title']); ?>"
                             style="width: 100%; border-radius: 0.5rem;">
                    </div>

                    <div style="flex: 1; min-width: 300px;">
                        <form method="POST">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?php echo $photo_to_edit['id']; ?>">

                            <div class="form-group">
                                <label class="form-label">Título</label>
                                <input type="text" name="title" class="form-input"
                                       value="<?php echo htmlspecialchars($photo_to_edit['title']); ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Descripción</label>
                                <textarea name="description" class="form-textarea"><?php echo htmlspecialchars($photo_to_edit['description']); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Álbum</label>
                                <select name="album_id" class="form-select">
                                    <option value="">Sin álbum</option>
                                    <?php foreach ($albums as $album): ?>
                                        <option value="<?php echo $album['id']; ?>"
                                                <?php echo $photo_to_edit['album_id'] == $album['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($album['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Etiquetas (separadas por comas)</label>
                                <input type="text" name="tags" class="form-input"
                                       value="<?php echo implode(', ', array_column($photo_tags, 'name')); ?>">
                            </div>

                            <div class="flex gap-2">
                                <button type="submit" class="btn btn-primary">Actualizar</button>
                                <a href="photos.php" class="btn btn-secondary">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Lista de Fotos -->
        <h2 class="mb-3">Todas las Fotos (<?php echo $total_photos; ?>)</h2>

        <?php if (empty($photos)): ?>
            <p class="text-light">No hay fotos en la galería.</p>
        <?php else: ?>
            <div class="photo-grid">
                <?php foreach ($photos as $photo): ?>
                    <div class="photo-card">
                        <div class="photo-card-image">
                            <img src="../<?php echo htmlspecialchars($photo['thumbnail_path']); ?>"
                                 alt="<?php echo htmlspecialchars($photo['title']); ?>">
                        </div>
                        <div style="padding: 1rem;">
                            <strong><?php echo htmlspecialchars($photo['title'] ?: 'Sin título'); ?></strong>
                            <p class="text-light" style="font-size: 0.875rem; margin: 0.5rem 0;">
                                <?php echo htmlspecialchars($photo['album_name'] ?: 'Sin álbum'); ?>
                            </p>
                            <div class="flex gap-1 mt-2">
                                <a href="?edit=<?php echo $photo['id']; ?>" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                    Editar
                                </a>
                                <form method="POST" style="display: inline;" onsubmit="return confirmDelete('¿Eliminar esta foto permanentemente?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $photo['id']; ?>">
                                    <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                        Eliminar
                                    </button>
                                </form>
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

    <script src="../assets/js/gallery.js"></script>
</body>
</html>
