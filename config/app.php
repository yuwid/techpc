<?php
// ============================================================
// config/app.php
// Constantes globales de la aplicación TechPC
// ============================================================

// URL base — ajusta si XAMPP usa otro directorio
defined('BASE_PATH') || define('BASE_PATH', dirname(__DIR__));
define('BASE_URL',      'http://localhost/techpc/public');

// Rutas de carpetas públicas
define('UPLOADS_PATH',  BASE_PATH . '/public/uploads/');
define('UPLOADS_URL',   BASE_URL  . '/uploads/');

// Imagen por defecto si el producto no tiene imagen
define('IMG_DEFAULT',   BASE_URL  . '/img/no-image.png');

// Paginación
define('PRODUCTOS_POR_PAGINA', 12);

// Tamaño máximo de subida de imágenes (2 MB)
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024);

// Tipos MIME permitidos para imágenes
define('IMG_TIPOS_PERMITIDOS', ['image/jpeg', 'image/png', 'image/webp']);

// Nombre de la sesión
define('SESSION_NAME', 'techpc_session');