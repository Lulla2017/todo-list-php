<?php
/**

 * @return PDO
 */
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        // Récupération des constantes ou valeurs par défaut
        $host    = defined('DB_HOST') ? DB_HOST : 'localhost';
        $dbname  = defined('DB_NAME') ? DB_NAME : 'todo_list_php';
        $user    = defined('DB_USER') ? DB_USER : 'root';
        $charset = defined('DB_CHARSET') ? DB_CHARSET : 'utf8mb4';

        // Pour MAMP, si DB_PASS est vide ou non définie, on utilise 'root'
        $pass = (defined('DB_PASS') && DB_PASS !== '') ? DB_PASS : 'root';

        $dsn = 'mysql:host=' . $host . ';dbname=' . $dbname . ';charset=' . $charset;

        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    return $pdo;
}