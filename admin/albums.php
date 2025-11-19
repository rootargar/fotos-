<?php
/**
 * Panel de Administración - Gestionar Álbumes
 */

require_once '../config/config.php';

$albumModel = new Album();

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $name = sanitize_input($_POST['name']);
                $description = sanitize_input($_POST['description'] ?? '');
                if (!empty($name)) {
                    $albumModel->create($name, $description);
                    set_flash_message('Álbum creado exitosamente.', 'success');
                }
                break;

            case 'update':
                $id = (int)$_POST['id'];
                $name = sanitize_input($_POST['name']);
                $description = sanitize_input($_POST['description'] ?? '');
                if (!empty($name) && $id > 0) {
                    $albumModel->update($id, $name, $description);
                    set_flash_message('Álbum actualizado exitosamente.', 'success');
                }
                break;

            case 'delete':
                $id = (int)$_POST['id'];
                if ($id > 0) {
                    $albumModel->delete($id);
                    set_flash_message('Álbum eliminado.', 'success');
                }
                break;
        }
        header('Location: albums.php');
        exit;
    }
}

// Obtener álbumes
$albums = $albumModel->getAll();

// Modo edición
$editing = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$album_to_edit = null;
if ($editing) {
    $album_to_edit = $albumModel->getById($editing);
}

$flash_message = get_flash_message();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Álbumes - Panel Admin</title>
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

        <h1 class="page-title">Gestionar Álbumes</h1>

        <!-- Formulario -->
        <div style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: var(--shadow-md); margin-bottom: 2rem;">
            <h2 class="mb-3"><?php echo $album_to_edit ? 'Editar Álbum' : 'Crear Nuevo Álbum'; ?></h2>
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $album_to_edit ? 'update' : 'create'; ?>">
                <?php if ($album_to_edit): ?>
                    <input type="hidden" name="id" value="<?php echo $album_to_edit['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label">Nombre del Álbum *</label>
                    <input type="text" name="name" class="form-input" required
                           value="<?php echo $album_to_edit ? htmlspecialchars($album_to_edit['name']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" class="form-textarea"><?php echo $album_to_edit ? htmlspecialchars($album_to_edit['description']) : ''; ?></textarea>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $album_to_edit ? 'Actualizar' : 'Crear'; ?> Álbum
                    </button>
                    <?php if ($album_to_edit): ?>
                        <a href="albums.php" class="btn btn-secondary">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Lista de Álbumes -->
        <h2 class="mb-3">Álbumes Existentes (<?php echo count($albums); ?>)</h2>

        <?php if (empty($albums)): ?>
            <p class="text-light">No hay álbumes creados.</p>
        <?php else: ?>
            <div class="album-grid">
                <?php foreach ($albums as $album): ?>
                    <div class="album-card">
                        <div class="album-body">
                            <h3 class="album-title"><?php echo htmlspecialchars($album['name']); ?></h3>
                            <?php if ($album['description']): ?>
                                <p class="album-description"><?php echo htmlspecialchars($album['description']); ?></p>
                            <?php endif; ?>
                            <div class="album-stats">
                                <span>📷 <?php echo $album['photo_count']; ?> fotos</span>
                            </div>
                            <div class="flex gap-2 mt-3">
                                <a href="?edit=<?php echo $album['id']; ?>" class="btn btn-primary" style="padding: 0.5rem 1rem;">
                                    Editar
                                </a>
                                <form method="POST" style="display: inline;" onsubmit="return confirmDelete('¿Eliminar este álbum? Las fotos no se eliminarán.');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $album['id']; ?>">
                                    <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem;">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/gallery.js"></script>
</body>
</html>
