<?php
// ============================================================
// models/Database.php
// Conexión PDO singleton — una sola instancia por petición
// ============================================================

require_once BASE_PATH . '/config/database.php';

class Database {

    private static ?PDO $instance = null;

    // Constructor privado — impide instanciación directa
    private function __construct() {}

    // Devuelve la instancia única de PDO
    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST, DB_NAME, DB_CHARSET
            );
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $opciones);
            } catch (PDOException $e) {
                // En producción no mostrar el mensaje real
                die('Error de conexión a la base de datos. Contacte al administrador.');
            }
        }
        return self::$instance;
    }
}
