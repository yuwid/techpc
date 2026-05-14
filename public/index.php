<?php
// ============================================================
// public/index.php
// Punto de entrada único de la aplicación TechPC
// ============================================================

// Autoload y configuración
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/app.php';
require_once BASE_PATH . '/models/Database.php';
require_once BASE_PATH . '/models/Models.php';
require_once BASE_PATH . '/models/Producto.php';
require_once BASE_PATH . '/router.php';

// Iniciar sesión con nombre personalizado
session_name(SESSION_NAME);
session_start();

// Enrutar la petición
$router = new Router();
$router->despachar();
