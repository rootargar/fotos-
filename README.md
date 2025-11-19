# 📷 PhotoGallery - Galería de Fotos Local

Sistema completo de gestión de fotos desarrollado en PHP + MySQL + HTML/CSS/JavaScript, optimizado para ejecutarse en XAMPP u otros entornos locales similares.

## 🌟 Características Principales

### Gestión de Fotos
- ✅ **Subida masiva** de fotos (múltiples archivos simultáneos)
- ✅ **Extracción automática de metadatos EXIF** (cámara, lente, ISO, apertura, velocidad, GPS, etc.)
- ✅ **Generación automática de miniaturas** optimizadas
- ✅ **Vista de galería responsive** con diseño tipo grid
- ✅ **CRUD completo** (Crear, Leer, Actualizar, Eliminar)
- ✅ **Contador de vistas** por foto

### Organización
- ✅ **Álbumes/Categorías** jerárquicos
- ✅ **Sistema de etiquetas (tags)** flexible
- ✅ **Marcador de favoritos** ❤️
- ✅ **Búsqueda avanzada** por título, descripción, álbum, tags, cámara, etc.

### Características Técnicas
- ✅ Soporte para **JPG, PNG, GIF, WebP**
- ✅ Base de datos **MySQL/MariaDB**
- ✅ **PDO** para seguridad contra inyecciones SQL
- ✅ Interfaz **responsive** (móvil, tablet, desktop)
- ✅ **Modal interactivo** para ver fotos en detalle
- ✅ **Paginación** automática
- ✅ Panel de administración completo

## 📋 Requisitos del Sistema

### Software Necesario
- **PHP**: 7.4 o superior (se recomienda PHP 8.0+)
- **MySQL/MariaDB**: 5.7 o superior
- **Apache**: 2.4 o superior (con mod_rewrite)
- **Extensiones PHP requeridas**:
  - PDO
  - pdo_mysql
  - GD (para procesamiento de imágenes)
  - exif (para lectura de metadatos)
  - mbstring

### Entornos Recomendados
- **XAMPP** (Windows, Mac, Linux)
- **WAMP** (Windows)
- **MAMP** (Mac)
- **LAMP** (Linux)

## 🚀 Instalación

### Paso 1: Copiar Archivos

1. Descarga o clona este repositorio
2. Copia la carpeta completa a tu directorio web:
   - **XAMPP**: `C:\xampp\htdocs\fotos-`
   - **WAMP**: `C:\wamp\www\fotos-`
   - **MAMP**: `/Applications/MAMP/htdocs/fotos-`

### Paso 2: Configurar Base de Datos

1. Abre **phpMyAdmin** en tu navegador:
   - Generalmente en: `http://localhost/phpmyadmin`

2. Importa el archivo SQL:
   - Haz clic en "Importar"
   - Selecciona el archivo: `database/schema.sql`
   - Haz clic en "Continuar"

   **O crea la base de datos manualmente**:
   ```sql
   -- Copia y pega el contenido de database/schema.sql
   -- en la pestaña SQL de phpMyAdmin
   ```

3. La base de datos `photo_gallery` será creada automáticamente con:
   - Tablas necesarias
   - Álbumes predeterminados
   - Configuraciones iniciales

### Paso 3: Configurar la Aplicación

1. Abre el archivo `config/config.php`

2. Ajusta las credenciales de tu base de datos:
   ```php
   define('DB_HOST', 'localhost');      // Host (generalmente localhost)
   define('DB_NAME', 'photo_gallery');  // Nombre de la base de datos
   define('DB_USER', 'root');           // Usuario (por defecto 'root' en XAMPP)
   define('DB_PASS', '');               // Contraseña (vacía por defecto en XAMPP)
   ```

3. Ajusta la URL base según tu configuración:
   ```php
   define('BASE_URL', 'http://localhost/fotos-');
   ```

4. (Opcional) Ajusta configuraciones:
   - Tamaño máximo de archivo
   - Dimensiones de miniaturas
   - Fotos por página
   - Zona horaria

### Paso 4: Configurar Permisos

Asegúrate de que las siguientes carpetas tengan permisos de escritura:

**En Windows (XAMPP)**: Generalmente no es necesario

**En Linux/Mac**:
```bash
chmod -R 755 uploads/
chmod -R 755 uploads/photos/
chmod -R 755 uploads/thumbnails/
```

### Paso 5: Acceder a la Aplicación

1. **Galería Principal**: `http://localhost/fotos-/`
2. **Panel de Administración**: `http://localhost/fotos-/admin/`

## 📖 Guía de Uso

### Subir Fotos

1. Ve al **Panel de Administración** → **Subir Fotos**
2. Selecciona un álbum (opcional)
3. Haz clic en "Seleccionar Fotos" o arrastra y suelta
4. Puedes seleccionar **múltiples fotos a la vez**
5. Haz clic en "Subir Fotos"

**Características de la subida**:
- Soporta subida múltiple (varias fotos simultáneas)
- Preview de imágenes antes de subir
- Extrae automáticamente metadatos EXIF
- Genera miniaturas optimizadas

### Crear Álbumes

1. Ve a **Panel Admin** → **Gestionar Álbumes**
2. Completa el formulario:
   - Nombre del álbum
   - Descripción (opcional)
3. Haz clic en "Crear Álbum"

### Organizar con Etiquetas

1. **Al editar una foto**:
   - Ve a **Panel Admin** → **Gestionar Fotos**
   - Haz clic en "Editar" en la foto deseada
   - Agrega etiquetas separadas por comas: `naturaleza, paisaje, montaña`

2. **Gestionar etiquetas**:
   - Ve a **Panel Admin** → **Gestionar Etiquetas**
   - Crea, edita o elimina etiquetas

### Buscar Fotos

1. Usa la barra de búsqueda en el header
2. Busca por:
   - Título de foto
   - Descripción
   - Nombre de archivo
   - Nombre de álbum
   - Etiquetas
   - Marca de cámara
   - Modelo de cámara

### Marcar Favoritos

- Haz clic en el corazón 🤍 de cualquier foto
- Se marcará como favorita ❤️
- Ve todas tus favoritas en: **Galería** → **Favoritos**

## 🗂️ Estructura del Proyecto

```
fotos-/
├── admin/                  # Panel de administración
│   ├── index.php          # Dashboard principal
│   ├── upload.php         # Subir fotos
│   ├── albums.php         # Gestionar álbumes
│   ├── photos.php         # Gestionar fotos
│   └── tags.php           # Gestionar etiquetas
├── api/                   # APIs REST para AJAX
│   ├── get_photo.php      # Obtener datos de foto
│   ├── toggle_favorite.php # Marcar/desmarcar favorito
│   └── search.php         # Búsqueda
├── assets/                # Recursos estáticos
│   ├── css/
│   │   └── style.css      # Estilos CSS
│   └── js/
│       └── gallery.js     # JavaScript de la galería
├── config/                # Configuración
│   └── config.php         # Archivo de configuración principal
├── database/              # Base de datos
│   └── schema.sql         # Esquema SQL completo
├── includes/              # Clases PHP
│   ├── Database.php       # Conexión a BD
│   ├── Photo.php          # Modelo de fotos
│   ├── Album.php          # Modelo de álbumes
│   └── Tag.php            # Modelo de etiquetas
├── uploads/               # Archivos subidos
│   ├── photos/            # Fotos originales
│   └── thumbnails/        # Miniaturas
├── index.php              # Página principal
├── albums.php             # Vista de álbumes
├── album.php              # Ver álbum individual
├── search.php             # Resultados de búsqueda
├── favorites.php          # Fotos favoritas
├── .htaccess             # Configuración Apache
└── README.md             # Esta documentación
```

## 🔧 Configuración Avanzada

### Ajustar Tamaño Máximo de Archivos

En `config/config.php`:
```php
define('MAX_FILE_SIZE', 10 * 1024 * 1024);  // 10 MB
```

También en `.htaccess`:
```apache
php_value upload_max_filesize 10M
php_value post_max_size 50M
```

### Cambiar Dimensiones de Miniaturas

En `config/config.php`:
```php
define('THUMBNAIL_WIDTH', 300);
define('THUMBNAIL_HEIGHT', 300);
define('THUMBNAIL_QUALITY', 85);  // Calidad JPEG (0-100)
```

### Modificar Fotos por Página

En `config/config.php`:
```php
define('PHOTOS_PER_PAGE', 24);
```

### Agregar Más Formatos de Imagen

En `config/config.php`:
```php
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp']);
define('ALLOWED_MIME_TYPES', [
    'image/jpeg',
    'image/png',
    'image/gif',
    'image/webp',
    'image/bmp'
]);
```

## ❓ Solución de Problemas

### Error: "No se puede conectar a la base de datos"
- Verifica que MySQL esté corriendo en XAMPP
- Revisa las credenciales en `config/config.php`
- Asegúrate de que la base de datos `photo_gallery` exista

### Las fotos no se suben
- Verifica permisos de la carpeta `uploads/`
- Aumenta el límite de tamaño en `.htaccess` y `config.php`
- Revisa que la extensión GD esté habilitada en PHP

### No se muestran miniaturas
- Verifica que la extensión GD esté instalada: `php -m | grep -i gd`
- Revisa permisos de `uploads/thumbnails/`

### No se extraen datos EXIF
- Verifica que la extensión EXIF esté habilitada: `php -m | grep -i exif`
- Solo JPG/JPEG soportan EXIF completo

### Error 404 al acceder
- Verifica que `mod_rewrite` esté habilitado en Apache
- Revisa la URL base en `config/config.php`
- Asegúrate de que `.htaccess` esté en la raíz

## 🔐 Seguridad

### Recomendaciones
1. **Cambia las credenciales de base de datos** en producción
2. **Protege el directorio admin** (opcional):
   ```apache
   # En admin/.htaccess
   AuthType Basic
   AuthName "Panel de Administración"
   AuthUserFile /ruta/a/.htpasswd
   Require valid-user
   ```
3. **Habilita HTTPS** en producción
4. **Mantén PHP actualizado**

## 📊 Características de la Base de Datos

### Tablas Principales
- **photos**: Almacena fotos y metadatos EXIF
- **albums**: Categorías/álbumes
- **tags**: Etiquetas
- **photo_tags**: Relación muchos-a-muchos
- **settings**: Configuraciones de la app

### Vistas SQL
- `v_photos_complete`: Fotos con información de álbum y tags
- `v_albums_stats`: Álbumes con estadísticas
- `v_tags_stats`: Tags con conteo de fotos

### Procedimientos Almacenados
- `sp_get_random_photos`: Obtiene fotos aleatorias
- `sp_search_photos`: Búsqueda avanzada

## 🎨 Personalización

### Cambiar Colores
Edita `assets/css/style.css` en la sección `:root`:
```css
:root {
    --primary-color: #2563eb;      /* Azul principal */
    --primary-dark: #1e40af;       /* Azul oscuro */
    --success-color: #10b981;      /* Verde éxito */
    --danger-color: #ef4444;       /* Rojo peligro */
}
```

### Modificar Logo
En cualquier archivo con `class="logo"`:
```php
<a href="index.php" class="logo">📷 Mi Galería</a>
```

## 📝 Licencia

Este proyecto es de código abierto y puede ser usado libremente para proyectos personales o comerciales.

## 🤝 Soporte

Si encuentras algún problema o tienes sugerencias:
1. Revisa la sección de **Solución de Problemas**
2. Verifica que cumples con los requisitos del sistema
3. Asegúrate de haber seguido todos los pasos de instalación

## 🎯 Próximas Características (Roadmap)

- [ ] Sistema de usuarios y permisos
- [ ] Compartir fotos por enlace
- [ ] Exportar álbumes completos (ZIP)
- [ ] Editor de imágenes básico
- [ ] Presentación de diapositivas (slideshow)
- [ ] Reconocimiento facial (AI)
- [ ] Geolocalización en mapas
- [ ] Comentarios en fotos
- [ ] API RESTful completa

## 📚 Tecnologías Utilizadas

- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL 5.7+ / MariaDB 10.2+
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Librería de Imágenes**: GD
- **Metadatos**: EXIF
- **Servidor Web**: Apache 2.4+

---

**Desarrollado con ❤️ para organizar tus fotos localmente**

Versión: 1.0.0 | Última actualización: 2025
