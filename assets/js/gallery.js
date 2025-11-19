/**
 * PhotoGallery - JavaScript
 * Funcionalidades interactivas de la galería
 */

// ============================================
// MODAL DE FOTO
// ============================================
class PhotoModal {
    constructor() {
        this.modal = null;
        this.init();
    }

    init() {
        // Crear modal si no existe
        if (!document.getElementById('photoModal')) {
            this.createModal();
        }
        this.modal = document.getElementById('photoModal');
        this.bindEvents();
    }

    createModal() {
        const modalHTML = `
            <div id="photoModal" class="modal">
                <div class="modal-content">
                    <button class="modal-close" onclick="photoModal.close()">&times;</button>
                    <img id="modalImage" class="modal-image" src="" alt="">
                    <div class="modal-details" id="modalDetails"></div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }

    bindEvents() {
        // Cerrar con ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.modal.classList.contains('active')) {
                this.close();
            }
        });

        // Cerrar al hacer click fuera del contenido
        this.modal.addEventListener('click', (e) => {
            if (e.target === this.modal) {
                this.close();
            }
        });
    }

    async open(photoId) {
        try {
            // Obtener datos de la foto
            const response = await fetch(`api/get_photo.php?id=${photoId}`);
            const data = await response.json();

            if (data.success) {
                this.displayPhoto(data.photo);
                this.modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            } else {
                alert('Error al cargar la foto');
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al cargar la foto');
        }
    }

    displayPhoto(photo) {
        const modalImage = document.getElementById('modalImage');
        const modalDetails = document.getElementById('modalDetails');

        // Mostrar imagen
        modalImage.src = photo.file_path;
        modalImage.alt = photo.title || 'Foto';

        // Mostrar detalles
        let detailsHTML = `
            <h2>${photo.title || 'Sin título'}</h2>
            ${photo.description ? `<p>${photo.description}</p>` : ''}
            <div class="exif-data">
        `;

        // Información básica
        detailsHTML += `
            <div class="exif-item">
                <div class="exif-label">Álbum</div>
                <div class="exif-value">${photo.album_name || 'Sin álbum'}</div>
            </div>
            <div class="exif-item">
                <div class="exif-label">Dimensiones</div>
                <div class="exif-value">${photo.width} × ${photo.height}</div>
            </div>
            <div class="exif-item">
                <div class="exif-label">Tamaño</div>
                <div class="exif-value">${formatFileSize(photo.file_size)}</div>
            </div>
        `;

        // Datos EXIF si existen
        if (photo.camera_make || photo.camera_model) {
            detailsHTML += `
                <div class="exif-item">
                    <div class="exif-label">Cámara</div>
                    <div class="exif-value">${photo.camera_make || ''} ${photo.camera_model || ''}</div>
                </div>
            `;
        }

        if (photo.lens) {
            detailsHTML += `
                <div class="exif-item">
                    <div class="exif-label">Lente</div>
                    <div class="exif-value">${photo.lens}</div>
                </div>
            `;
        }

        if (photo.focal_length) {
            detailsHTML += `
                <div class="exif-item">
                    <div class="exif-label">Distancia focal</div>
                    <div class="exif-value">${photo.focal_length}</div>
                </div>
            `;
        }

        if (photo.aperture) {
            detailsHTML += `
                <div class="exif-item">
                    <div class="exif-label">Apertura</div>
                    <div class="exif-value">${photo.aperture}</div>
                </div>
            `;
        }

        if (photo.shutter_speed) {
            detailsHTML += `
                <div class="exif-item">
                    <div class="exif-label">Velocidad</div>
                    <div class="exif-value">${photo.shutter_speed}</div>
                </div>
            `;
        }

        if (photo.iso) {
            detailsHTML += `
                <div class="exif-item">
                    <div class="exif-label">ISO</div>
                    <div class="exif-value">${photo.iso}</div>
                </div>
            `;
        }

        if (photo.taken_at) {
            detailsHTML += `
                <div class="exif-item">
                    <div class="exif-label">Fecha de captura</div>
                    <div class="exif-value">${formatDate(photo.taken_at)}</div>
                </div>
            `;
        }

        detailsHTML += `</div>`;

        // Tags
        if (photo.tags && photo.tags.length > 0) {
            detailsHTML += `
                <div class="mt-3">
                    <strong>Etiquetas:</strong>
                    <div class="photo-tags mt-1">
                        ${photo.tags.map(tag => `<span class="tag">${tag.name}</span>`).join('')}
                    </div>
                </div>
            `;
        }

        modalDetails.innerHTML = detailsHTML;
    }

    close() {
        this.modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Inicializar modal
const photoModal = new PhotoModal();

// ============================================
// FAVORITOS
// ============================================
async function toggleFavorite(photoId, element) {
    try {
        const response = await fetch('api/toggle_favorite.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ photo_id: photoId })
        });

        const data = await response.json();

        if (data.success) {
            element.classList.toggle('active');
            element.textContent = data.is_favorite ? '❤️' : '🤍';
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

// ============================================
// SUBIDA MÚLTIPLE DE ARCHIVOS
// ============================================
class MultiUpload {
    constructor(formId, fileInputId, previewId) {
        this.form = document.getElementById(formId);
        this.fileInput = document.getElementById(fileInputId);
        this.preview = document.getElementById(previewId);
        this.files = [];

        this.init();
    }

    init() {
        if (!this.form || !this.fileInput) return;

        this.fileInput.addEventListener('change', (e) => {
            this.handleFiles(e.target.files);
        });

        // Drag and drop
        const dropZone = this.fileInput.closest('.file-upload');
        if (dropZone) {
            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropZone.classList.add('dragover');
            });

            dropZone.addEventListener('dragleave', () => {
                dropZone.classList.remove('dragover');
            });

            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.classList.remove('dragover');
                this.handleFiles(e.dataTransfer.files);
            });
        }
    }

    handleFiles(fileList) {
        this.files = Array.from(fileList);
        this.displayPreview();
    }

    displayPreview() {
        if (!this.preview) return;

        this.preview.innerHTML = '';

        this.files.forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const div = document.createElement('div');
                    div.className = 'upload-preview-item';
                    div.innerHTML = `
                        <img src="${e.target.result}" alt="${file.name}">
                        <button type="button" onclick="multiUpload.removeFile(${index})">×</button>
                        <span>${file.name}</span>
                    `;
                    this.preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    removeFile(index) {
        this.files.splice(index, 1);
        this.displayPreview();

        // Actualizar input
        const dt = new DataTransfer();
        this.files.forEach(file => dt.items.add(file));
        this.fileInput.files = dt.files;
    }

    async upload(albumId = null) {
        const formData = new FormData();

        this.files.forEach((file, index) => {
            formData.append('photos[]', file);
        });

        if (albumId) {
            formData.append('album_id', albumId);
        }

        try {
            const response = await fetch('api/upload_photos.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error:', error);
            return { success: false, error: 'Error al subir las fotos' };
        }
    }
}

// ============================================
// BÚSQUEDA EN TIEMPO REAL
// ============================================
let searchTimeout;
function liveSearch(query, resultsContainer) {
    clearTimeout(searchTimeout);

    searchTimeout = setTimeout(async () => {
        if (query.length < 2) {
            resultsContainer.innerHTML = '';
            return;
        }

        try {
            const response = await fetch(`api/search.php?q=${encodeURIComponent(query)}`);
            const data = await response.json();

            if (data.success) {
                displaySearchResults(data.results, resultsContainer);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }, 300);
}

function displaySearchResults(results, container) {
    if (results.length === 0) {
        container.innerHTML = '<p>No se encontraron resultados</p>';
        return;
    }

    let html = '<div class="search-results">';
    results.forEach(photo => {
        html += `
            <div class="search-result-item" onclick="photoModal.open(${photo.id})">
                <img src="${photo.thumbnail_path}" alt="${photo.title}">
                <div>
                    <strong>${photo.title}</strong>
                    <span>${photo.album_name || 'Sin álbum'}</span>
                </div>
            </div>
        `;
    });
    html += '</div>';

    container.innerHTML = html;
}

// ============================================
// UTILIDADES
// ============================================
function formatFileSize(bytes) {
    if (bytes >= 1073741824) {
        return (bytes / 1073741824).toFixed(2) + ' GB';
    } else if (bytes >= 1048576) {
        return (bytes / 1048576).toFixed(2) + ' MB';
    } else if (bytes >= 1024) {
        return (bytes / 1024).toFixed(2) + ' KB';
    } else {
        return bytes + ' bytes';
    }
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// ============================================
// CONFIRMACIÓN DE ELIMINACIÓN
// ============================================
function confirmDelete(message = '¿Estás seguro de que deseas eliminar esto?') {
    return confirm(message);
}

// ============================================
// AUTO-OCULTAR ALERTAS
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});
