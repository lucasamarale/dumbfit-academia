<?php
// =========================================================
// Configuração do Banco de Dados
// USE_SQLITE = true  -> SQLite (sem instalação, padrao para demo)
// USE_SQLITE = false -> MySQL  (producao, edite as constantes abaixo)
// =========================================================

define('USE_SQLITE', true);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'academia');
define('DB_PORT', '3306');

/**
 * Retorna instancia PDO (singleton)
 */
function getConn(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        if (USE_SQLITE) {
            $db_file = __DIR__ . '/academia.sqlite';
            $pdo = new PDO('sqlite:' . $db_file, null, null, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec("PRAGMA foreign_keys = ON;");
        } else {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT
                 . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        }
    }
    return $pdo;
}
