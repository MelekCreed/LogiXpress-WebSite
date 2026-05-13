<?php
require_once __DIR__ . '/env.php';

class config
{
    private static $pdo = null;

    // This function returns a PDO connection
    public static function getConnexion()
    {
        if (!isset(self::$pdo)) {
            $servername = app_env('DB_HOST', 'localhost');
            $port = app_env('DB_PORT', '3306');
            $username = app_env('DB_USER', 'root');
            $password = app_env('DB_PASSWORD', '');
            $dbname = app_env('DB_NAME', 'db');
            try {
                self::$pdo = new PDO(
                    "mysql:host={$servername};port={$port};dbname={$dbname};charset=utf8mb4",
                    $username,
                    $password
                );
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                die('Erreur: ' . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
?>
