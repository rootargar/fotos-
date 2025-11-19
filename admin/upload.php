<?php
/**
 * Panel de Administración - Subir Fotos
 */

require_once '../config/config.php';

$albumModel = new Album();
$albums = $albumModel->getAll();

// Procesar subida
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photos'])) {
    $photoModel = new Photo();
    $album_id = !empty($_POST['album_id']) ? (int)$_POST['album_id'] : null;

    $uploaded = 0;
    $errors = [];

    $files = $_FILES['photos'];
    $file_count = count($files['name']);

    for ($i = 0; $i < $file_count; $i++) {
        // Reconstruir array de archivo individual
        $file = [
            'name' => $files['name'][$i],
            'type' => $files['type'][$i],
            'tmp_name' => $files['tmp_name'][$i],
            'error' => $files['error'][$i],
            'size' => $files['size'][$i]
        ];

        // Intentar subir
        $result = $photoModel->upload(
            $file,
            $album_id,
            $_POST['title'][$i] ?? '',
            $_POST['description'][$i] ?? ''
        );

        if ($result['success']) {
            $uploaded++;
        } else {
            $errors[] = $file['name'] . ': ' . $result['error'];
        }
    }

    if ($uploaded > 0) {
        set_flash_message("Se subieron correctamente $uploaded foto(s).", 'success');
    }

    if (!empty($errors)) {
        set_flash_message('Errores: ' . implode(', ', $errors), 'error');
    }

    header('Location: upload.php');
    exit;
}

$flash_message = get_flash_message();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Fotos - Panel Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .upload-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        .upload-preview-item {
            position: relative;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 0.5rem;
        }
        .upload-preview-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 0.25rem;
        }
        .upload-preview-item button {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: rgba(239, 68, 68, 0.9);
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 1.25rem;
        }
        .upload-preview-item span {
            display: block;
            font-size: 0.75rem;
            margin-top: 0.5rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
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

        <h1 class="page-title">Subir Fotos</h1>

        <form method="POST" enctype="multipart/form-data" id="uploadForm">
            <div class="form-group">
                <label class="form-label">Seleccionar Álbum (opcional)</label>
                <select name="album_id" class="form-select">
                    <option value="">Sin álbum</option>
                    <?php foreach ($albums as $album): ?>
                        <option value="<?php echo $album['id']; ?>">
                            <?php echo htmlspecialchars($album['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Seleccionar Fotos</label>
                <div class="file-upload">
                    <input type="file" name="photos[]" id="photoInput" accept="image/*" multiple required>
                    <label for="photoInput" style="cursor: pointer;">
                        <div style="font-size: 3rem; margin-bottom: 1rem;">📤</div>
                        <p><strong>Haz clic para seleccionar fotos</strong></p>
                        <p class="text-light">o arrastra y suelta aquí</p>
                        <p class="text-light mt-2">Formatos: JPG, PNG, GIF, WebP (máx. <?php echo format_file_size(MAX_FILE_SIZE); ?>)</p>
                    </label>
                </div>
                <div id="uploadPreview" class="upload-preview"></div>
            </div>

            <button type="submit" class="btn btn-success" id="uploadBtn">
                Subir Fotos
            </button>
        </form>
    </div>

    <script src="../assets/js/gallery.js"></script>
    <script>
        const photoInput = document.getElementById('photoInput');
        const uploadPreview = document.getElementById('uploadPreview');
        const uploadForm = document.getElementById('uploadForm');
        let selectedFiles = [];

        photoInput.addEventListener('change', function(e) {
            handleFiles(this.files);
        });

        // Drag and drop
        const dropZone = document.querySelector('.file-upload');

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = 'var(--primary-color)';
            dropZone.style.backgroundColor = 'rgba(37, 99, 235, 0.05)';
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.style.borderColor = 'var(--border-color)';
            dropZone.style.backgroundColor = '';
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = 'var(--border-color)';
            dropZone.style.backgroundColor = '';
            handleFiles(e.dataTransfer.files);
        });

        function handleFiles(files) {
            selectedFiles = Array.from(files);
            displayPreview();
        }

        function displayPreview() {
            uploadPreview.innerHTML = '';

            selectedFiles.forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const div = document.createElement('div');
                        div.className = 'upload-preview-item';
                        div.innerHTML = `
                            <img src="${e.target.result}" alt="${file.name}">
                            <button type="button" onclick="removeFile(${index})">&times;</button>
                            <span title="${file.name}">${file.name}</span>
                        `;
                        uploadPreview.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        function removeFile(index) {
            selectedFiles.splice(index, 1);

            // Actualizar el input de archivos
            const dt = new DataTransfer();
            selectedFiles.forEach(file => dt.items.add(file));
            photoInput.files = dt.files;

            displayPreview();
        }
    </script>
</body>
</html>
