<?php
/**
 * Panel de Administración - Gestionar Etiquetas
 */

require_once '../config/config.php';

$tagModel = new Tag();

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $name = sanitize_input($_POST['name']);
                $description = sanitize_input($_POST['description'] ?? '');
                if (!empty($name)) {
                    $tagModel->create($name, $description);
                    set_flash_message('Etiqueta creada exitosamente.', 'success');
                }
                break;

            case 'update':
                $id = (int)$_POST['id'];
                $name = sanitize_input($_POST['name']);
                $description = sanitize_input($_POST['description'] ?? '');
                if (!empty($name) && $id > 0) {
                    $tagModel->update($id, $name, $description);
                    set_flash_message('Etiqueta actualizada.', 'success');
                }
                break;

            case 'delete':
                $id = (int)$_POST['id'];
                if ($id > 0) {
                    $tagModel->delete($id);
                    set_flash_message('Etiqueta eliminada.', 'success');
                }
                break;
        }
        header('Location: tags.php');
        exit;
    }
}

$tags = $tagModel->getAll();

$editing = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$tag_to_edit = null;
if ($editing) {
    $tag_to_edit = $tagModel->getById($editing);
}

$flash_message = get_flash_message();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Etiquetas - Panel Admin</title>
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

        <h1 class="page-title">Gestionar Etiquetas</h1>

        <!-- Formulario -->
        <div style="background: white; padding: 2rem; border-radius: 0.75rem; box-shadow: var(--shadow-md); margin-bottom: 2rem;">
            <h2 class="mb-3"><?php echo $tag_to_edit ? 'Editar Etiqueta' : 'Crear Nueva Etiqueta'; ?></h2>
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $tag_to_edit ? 'update' : 'create'; ?>">
                <?php if ($tag_to_edit): ?>
                    <input type="hidden" name="id" value="<?php echo $tag_to_edit['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label class="form-label">Nombre de la Etiqueta *</label>
                    <input type="text" name="name" class="form-input" required
                           value="<?php echo $tag_to_edit ? htmlspecialchars($tag_to_edit['name']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Descripción</label>
                    <input type="text" name="description" class="form-input"
                           value="<?php echo $tag_to_edit ? htmlspecialchars($tag_to_edit['description']) : ''; ?>">
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <?php echo $tag_to_edit ? 'Actualizar' : 'Crear'; ?> Etiqueta
                    </button>
                    <?php if ($tag_to_edit): ?>
                        <a href="tags.php" class="btn btn-secondary">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Lista de Etiquetas -->
        <h2 class="mb-3">Etiquetas Existentes (<?php echo count($tags); ?>)</h2>

        <?php if (empty($tags)): ?>
            <p class="text-light">No hay etiquetas creadas.</p>
        <?php else: ?>
            <div style="background: white; padding: 1.5rem; border-radius: 0.75rem; box-shadow: var(--shadow-md);">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border-color);">
                            <th style="padding: 1rem; text-align: left;">Nombre</th>
                            <th style="padding: 1rem; text-align: left;">Descripción</th>
                            <th style="padding: 1rem; text-align: center;">Fotos</th>
                            <th style="padding: 1rem; text-align: right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tags as $tag): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: 1rem;">
                                    <span class="tag"><?php echo htmlspecialchars($tag['name']); ?></span>
                                </td>
                                <td style="padding: 1rem; color: var(--text-light);">
                                    <?php echo htmlspecialchars($tag['description']); ?>
                                </td>
                                <td style="padding: 1rem; text-align: center;">
                                    <?php echo $tag['photo_count']; ?>
                                </td>
                                <td style="padding: 1rem; text-align: right;">
                                    <a href="?edit=<?php echo $tag['id']; ?>" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                        Editar
                                    </a>
                                    <form method="POST" style="display: inline;" onsubmit="return confirmDelete('¿Eliminar esta etiqueta?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $tag['id']; ?>">
                                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="../assets/js/gallery.js"></script>
</body>
</html>
